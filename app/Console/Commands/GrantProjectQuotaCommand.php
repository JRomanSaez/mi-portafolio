<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\Monetization\Actions\GrantProjectQuotaAction;
use Illuminate\Console\Command;

class GrantProjectQuotaCommand extends Command
{
    protected $signature = 'project-quota:grant
        {user : Email or username}
        {quantity : Number of extra projects}
        {--reason= : Internal reason for the grant}';

    protected $description = 'Grant extra project capacity to a user.';

    public function handle(GrantProjectQuotaAction $action): int
    {
        $identifier = (string) $this->argument('user');
        $quantity = (int) $this->argument('quantity');

        $user = User::where('email', $identifier)
            ->orWhere('username', $identifier)
            ->first();

        if ($user === null) {
            $this->error('User not found.');

            return self::FAILURE;
        }

        $quota = $action->handle(
            user: $user,
            quantity: $quantity,
            type: 'manual_grant',
            source: 'artisan',
            reason: $this->option('reason'),
        );

        $this->info("Granted {$quantity} extra projects to {$user->email}.");
        $this->line('Effective limit: ' . ($quota->effectiveLimit() ?? 'unlimited'));

        return self::SUCCESS;
    }
}
