<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Relation::enforceMorphMap([
            'ticket' => \Modules\Tickets\Models\Ticket::class,
            'ticket_message' => \Modules\Tickets\Models\TicketMessage::class,
            'company' => \Modules\Companies\Models\Company::class,
            'user' => \App\Models\User::class,
            'agent' => \Modules\Users\Models\Agent::class,
        ]);
    }
}
