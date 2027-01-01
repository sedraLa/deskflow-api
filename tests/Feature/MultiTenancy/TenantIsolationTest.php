<?php

namespace Tests\Feature\MultiTenancy;

use App\Services\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Companies\Models\Company;
use Modules\Companies\Models\SubscriptionPlan;
use Modules\Departments\Models\AssignmentStrategy;
use Modules\Departments\Models\Department;
use Modules\Tickets\Models\Ticket;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    // ─── Shared helpers ────────────────────────────────────────────────────────

    private function createCompany(): Company
    {
        $plan = SubscriptionPlan::create([
            'name'                 => 'Test Plan',
            'employee_limit'       => 50,
            'monthly_ticket_limit' => 1000,
            'attachment_limit_mb'  => 25,
            'public_api_access'    => false,
            'api_rate_limit'       => 0,
        ]);

        return Company::create([
            'name'                 => fake()->company(),
            'email'                => fake()->unique()->companyEmail(),
            'timezone'             => 'UTC',
            'status'               => 'active',
            'subscription_plan_id' => $plan->id,
        ]);
    }

    private function assignmentStrategyId(): int
    {
        return AssignmentStrategy::firstOrCreate(
            ['code' => 'none'],
            ['name' => 'None', 'is_active' => true]
        )->id;
    }

    private function createDepartment(Company $company): Department
    {
        return Department::create([
            'company_id'             => $company->id,
            'assignment_strategy_id' => $this->assignmentStrategyId(),
            'name'                   => 'Support',
        ]);
    }

    private function createUser(Company $company): \App\Models\User
    {
        return \App\Models\User::factory()->forCompany($company)->create();
    }

    /**
     * Seed a Ticket for the given company by temporarily activating its context.
     * Uses a finally block to guarantee context is cleared after seeding.
     */
    private function createTicketFor(Company $company, Department $department, \App\Models\User $customer): Ticket
    {
        $context = app(TenantContext::class);
        $context->setCompanyId($company->id);

        try {
            return Ticket::create([
                'customer_id'   => $customer->id,
                'department_id' => $department->id,
                'ticket_number' => 'TKT-' . strtoupper(substr(md5(uniqid('', true)), 0, 8)),
                'subject'       => fake()->sentence(5),
                'description'   => fake()->paragraph(),
                'status'        => 'open',
                'priority'      => 'medium',
            ]);
        } finally {
            $context->clear();
        }
    }

    // ─── Test 1: Tenant Identification ─────────────────────────────────────────
    //
    // Verifies that the correct company ID is active during the request AND
    // that the context is cleared after the request completes.
    // We inject the company ID into the response via a custom header from a
    // test-only route override — but since modifying routes is outside scope,
    // we instead verify isolation proof: only the correct company's tickets
    // appear, and the context is empty afterward.
    //
    // Strengthened: we seed one ticket for Company A and one for Company B, then
    // assert the response contains exactly the Company A ticket. If the middleware
    // had resolved the wrong company ID, the wrong ticket would appear.

    public function test_tenant_context_resolves_correct_company_for_authenticated_user(): void
    {
        $companyA = $this->createCompany();
        $companyB = $this->createCompany();

        $deptA = $this->createDepartment($companyA);
        $deptB = $this->createDepartment($companyB);

        $userA   = $this->createUser($companyA);
        $userB   = $this->createUser($companyB);

        $ticketA = $this->createTicketFor($companyA, $deptA, $userA);
        $ticketB = $this->createTicketFor($companyB, $deptB, $userB);

        $response = $this->actingAs($userA)->getJson('/api/v1/tickets');

        $response->assertStatus(200);

        $ids = collect($response->json())->pluck('id');

        // The response must contain exactly Company A's ticket — proving the correct
        // tenant was resolved during the request.
        $this->assertTrue($ids->contains($ticketA->id), 'Company A ticket must appear: correct tenant was resolved.');
        $this->assertFalse($ids->contains($ticketB->id), 'Company B ticket must not appear: wrong tenant would have been resolved.');

        // Context must be cleared after the request (middleware finally block).
        $this->assertFalse(app(TenantContext::class)->hasCompany(), 'TenantContext must be cleared after the request.');
    }

    // ─── Test 2: Tenant Isolation on Index ─────────────────────────────────────

    public function test_ticket_index_returns_only_company_a_tickets(): void
    {
        $companyA = $this->createCompany();
        $companyB = $this->createCompany();

        $deptA = $this->createDepartment($companyA);
        $deptB = $this->createDepartment($companyB);

        $userA = $this->createUser($companyA);
        $userB = $this->createUser($companyB);

        $ticketA1 = $this->createTicketFor($companyA, $deptA, $userA);
        $ticketA2 = $this->createTicketFor($companyA, $deptA, $userA);
        $ticketB1 = $this->createTicketFor($companyB, $deptB, $userB);
        $ticketB2 = $this->createTicketFor($companyB, $deptB, $userB);

        $response = $this->actingAs($userA)->getJson('/api/v1/tickets');

        $response->assertStatus(200);

        $ids = collect($response->json())->pluck('id');

        $this->assertTrue($ids->contains($ticketA1->id), 'Company A ticket 1 should appear.');
        $this->assertTrue($ids->contains($ticketA2->id), 'Company A ticket 2 should appear.');
        $this->assertFalse($ids->contains($ticketB1->id), 'Company B ticket 1 must not appear.');
        $this->assertFalse($ids->contains($ticketB2->id), 'Company B ticket 2 must not appear.');
    }

    // ─── Test 3: Cross-Tenant Ticket Access (show) ─────────────────────────────

    public function test_company_a_user_cannot_view_company_b_ticket(): void
    {
        $companyA = $this->createCompany();
        $companyB = $this->createCompany();

        $deptB = $this->createDepartment($companyB);
        $userA = $this->createUser($companyA);
        $userB = $this->createUser($companyB);

        $ticketB = $this->createTicketFor($companyB, $deptB, $userB);

        $response = $this->actingAs($userA)->getJson("/api/v1/tickets/{$ticketB->id}");

        $response->assertStatus(404);
    }

    // ─── Test 4: Cross-Tenant Update Protection ─────────────────────────────────

    public function test_company_a_user_cannot_update_company_b_ticket(): void
    {
        $companyA = $this->createCompany();
        $companyB = $this->createCompany();

        $deptB = $this->createDepartment($companyB);
        $userA = $this->createUser($companyA);
        $userB = $this->createUser($companyB);

        $ticketB          = $this->createTicketFor($companyB, $deptB, $userB);
        $originalSubject  = $ticketB->subject;

        $response = $this->actingAs($userA)->putJson("/api/v1/tickets/{$ticketB->id}", [
            'subject' => 'Hijacked subject',
        ]);

        $response->assertStatus(404);

        $this->assertDatabaseHas('tickets', [
            'id'      => $ticketB->id,
            'subject' => $originalSubject,
        ]);
    }

    // ─── Test 5: Cross-Tenant Delete Protection ─────────────────────────────────

    public function test_company_a_user_cannot_delete_company_b_ticket(): void
    {
        $companyA = $this->createCompany();
        $companyB = $this->createCompany();

        $deptB = $this->createDepartment($companyB);
        $userA = $this->createUser($companyA);
        $userB = $this->createUser($companyB);

        $ticketB = $this->createTicketFor($companyB, $deptB, $userB);

        $response = $this->actingAs($userA)->deleteJson("/api/v1/tickets/{$ticketB->id}");

        $response->assertStatus(404);

        $this->assertDatabaseHas('tickets', ['id' => $ticketB->id]);
    }

    // ─── Test 6: Forged company_id Protection ──────────────────────────────────

    public function test_forged_company_id_in_request_is_ignored_on_create(): void
    {
        $companyA = $this->createCompany();
        $companyB = $this->createCompany();

        $deptA = $this->createDepartment($companyA);
        $userA = $this->createUser($companyA);

        $response = $this->actingAs($userA)->postJson('/api/v1/tickets', [
            'subject'       => 'Prototype isolation test',
            'description'   => 'Testing tenant isolation',
            'department_id' => $deptA->id,
            'ticket_number' => 'TKT-FORGE',
            'company_id'    => $companyB->id, // Forged — must be ignored.
        ]);

        $response->assertStatus(201);

        $createdId = $response->json('id');

        $this->assertDatabaseHas('tickets', [
            'id'         => $createdId,
            'company_id' => $companyA->id,
        ]);

        $this->assertDatabaseMissing('tickets', [
            'company_id'    => $companyB->id,
            'ticket_number' => 'TKT-FORGE',
        ]);
    }

    // ─── Test 7: Missing Tenant Context ─────────────────────────────────────────

    public function test_tenant_scope_fails_safely_without_tenant_context(): void
    {
        $companyA = $this->createCompany();
        $deptA    = $this->createDepartment($companyA);
        $userA    = $this->createUser($companyA);

        $this->createTicketFor($companyA, $deptA, $userA);

        $context = app(TenantContext::class);
        $this->assertFalse($context->hasCompany());

        $this->expectException(\RuntimeException::class);
        Ticket::all(); // Must throw because no company context is active.
    }

    // ─── Test 8: Tenant Context Cleanup ─────────────────────────────────────────

    public function test_tenant_context_does_not_leak_between_requests(): void
    {
        $companyA = $this->createCompany();
        $companyB = $this->createCompany();

        $deptA = $this->createDepartment($companyA);
        $deptB = $this->createDepartment($companyB);

        $userA = $this->createUser($companyA);
        $userB = $this->createUser($companyB);

        $ticketA = $this->createTicketFor($companyA, $deptA, $userA);
        $ticketB = $this->createTicketFor($companyB, $deptB, $userB);

        // Request 1: Company A user.
        $responseA = $this->actingAs($userA)->getJson('/api/v1/tickets');
        $responseA->assertStatus(200);
        $idsA = collect($responseA->json())->pluck('id');
        $this->assertTrue($idsA->contains($ticketA->id));
        $this->assertFalse($idsA->contains($ticketB->id));

        // Request 2: Company B user — context from request 1 must not persist.
        $responseB = $this->actingAs($userB)->getJson('/api/v1/tickets');
        $responseB->assertStatus(200);
        $idsB = collect($responseB->json())->pluck('id');
        $this->assertTrue($idsB->contains($ticketB->id));
        $this->assertFalse($idsB->contains($ticketA->id));

        $this->assertFalse(app(TenantContext::class)->hasCompany());
    }

    // ─── Test 9: Cross-Tenant Department on Create ─────────────────────────────
    //
    // Company A user attempts to create a ticket using Company B's department_id.
    // The validation must reject this (422), and no ticket must be stored.

    public function test_store_rejects_department_belonging_to_another_company(): void
    {
        $companyA = $this->createCompany();
        $companyB = $this->createCompany();

        // Department belongs to Company B — not Company A.
        $deptB = $this->createDepartment($companyB);
        $userA = $this->createUser($companyA);

        $response = $this->actingAs($userA)->postJson('/api/v1/tickets', [
            'subject'       => 'Cross-tenant department test',
            'description'   => 'This should be rejected.',
            'department_id' => $deptB->id,
            'ticket_number' => 'TKT-DEPTX',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['department_id']);

        // No ticket must have been created — not under Company A or Company B.
        $this->assertDatabaseMissing('tickets', ['ticket_number' => 'TKT-DEPTX']);
    }

    // ─── Test 10: Unauthenticated Request Returns 401 ──────────────────────────
    //
    // A request without authentication must not reach TenantMiddleware and must
    // not establish any tenant context.

    public function test_unauthenticated_request_returns_401(): void
    {
        $response = $this->getJson('/api/v1/tickets');

        $response->assertStatus(401);

        // No tenant context must have been established.
        $this->assertFalse(app(TenantContext::class)->hasCompany());
    }

    // ─── Test 11: Authenticated User Without Company Returns 403 ───────────────
    //
    // An authenticated user with no company association (company_id = null) must
    // be rejected by TenantMiddleware before any tenant context is set.

    public function test_user_without_company_association_receives_403(): void
    {
        // Create a user with no company (e.g. a super admin or an unassigned user).
        $userWithoutCompany = \App\Models\User::factory()->create([
            'company_id' => null,
        ]);

        $response = $this->actingAs($userWithoutCompany)->getJson('/api/v1/tickets');

        $response->assertStatus(403);

        // TenantContext must not have been set.
        $this->assertFalse(app(TenantContext::class)->hasCompany());
    }
}
