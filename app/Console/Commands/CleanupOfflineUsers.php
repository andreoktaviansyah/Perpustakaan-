<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CleanupOfflineUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:cleanup-offline';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark users as offline if they have been inactive for more than 5 minutes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $offlineThreshold = now()->subMinutes(5);
        
        $affectedUsers = \App\Models\User::where('is_online', true)
            ->where('last_activity', '<', $offlineThreshold)
            ->update(['is_online' => false]);
            
        $this->info("Marked {$affectedUsers} users as offline.");
        
        return 0;
    }
}
