<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\WeMissYouNotification;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:login-reminder')]
#[Description('Command description')]
class LoginReminder extends Command
{
    protected $signature = 'app:login-reminder';

    protected $description = 'Send email notification to clients who have not logged in for the past month';

    public function handle()
    {
        $inactiveClients = User::where('role', 'user')
            ->where('last_login_at', '<=', now()->subMonth())
            ->get();

        foreach ($inactiveClients as $client) {
            $client->notify(new WeMissYouNotification());
        }

        $this->info('Login reminders sent to ' . $inactiveClients->count() . ' inactive clients.');
    }
}
