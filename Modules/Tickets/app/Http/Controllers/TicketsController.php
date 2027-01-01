<?php

namespace Modules\Tickets\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Tickets\Models\Ticket;

class TicketsController extends Controller
{
    /**
     * List all tickets belonging to the authenticated user's company.
     * TenantScope automatically restricts results to the current company.
     */
    public function index(): JsonResponse
    {
        $tickets = Ticket::all();

        return response()->json($tickets);
    }

    /**
     * Show a single ticket.
     * TenantScope ensures a 404 is returned if the ticket belongs to another company.
     */
    public function show(int $id): JsonResponse
    {
        $ticket = Ticket::findOrFail($id);

        return response()->json($ticket);
    }

    /**
     * Create a new ticket.
     * company_id is always taken from TenantContext — never from the request.
     */
    public function store(Request $request): JsonResponse
    {
        /** @var TenantContext $tenantContext */
        $tenantContext = app(TenantContext::class);

        $validated = $request->validate([
            'subject'       => ['required', 'string', 'max:255'],
            'description'   => ['required', 'string'],
            'department_id' => [
                'required',
                'integer',
                // Validate that the department exists AND belongs to the current tenant.
                Rule::exists('departments', 'id')->where('company_id', $tenantContext->getCompanyId()),
            ],
            'ticket_number' => ['required', 'string', 'max:50'],
            'priority'      => ['sometimes', 'string'],
            'status'        => ['sometimes', 'string'],
        ]);

        $validated['customer_id'] = $request->user()->id;

        // company_id is intentionally NOT included — it is set by the Ticket model's
        // creating event from TenantContext, overriding any client-supplied value.
        $ticket = Ticket::create($validated);

        return response()->json($ticket, 201);
    }

    /**
     * Update a ticket.
     * TenantScope ensures a 404 if the ticket belongs to another company.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $ticket = Ticket::findOrFail($id);

        $validated = $request->validate([
            'subject'     => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'priority'    => ['sometimes', 'string'],
            'status'      => ['sometimes', 'string'],
        ]);

        $ticket->update($validated);

        return response()->json($ticket);
    }

    /**
     * Delete a ticket.
     * TenantScope ensures a 404 if the ticket belongs to another company.
     */
    public function destroy(int $id): JsonResponse
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->delete();

        return response()->json(null, 204);
    }
}
