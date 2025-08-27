<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Material;
use App\Models\User;
use App\Mail\ExpiredMaterialsNotification;
use Illuminate\Support\Facades\Mail;

class SendExpiredMaterialsNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'materials:send-expired-notifications {--force : Send notifications even if none are expired}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email notifications for expired and expiring soon materials';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired and expiring materials...');

        // Get expired materials
        $expiredMaterials = Material::where('expired', '<', now())->get();
        
        // Get materials expiring soon (within 7 days)
        $expiringSoonMaterials = Material::expiringSoon()->get();

        $this->info("Found {$expiredMaterials->count()} expired materials");
        $this->info("Found {$expiringSoonMaterials->count()} materials expiring soon");

        // Only send if there are materials to notify about, unless forced
        if (($expiredMaterials->count() + $expiringSoonMaterials->count()) === 0 && !$this->option('force')) {
            $this->info('No expired or expiring materials found. Notifications not sent.');
            return 0;
        }

        // Get all admin users to notify
        $adminUsers = User::where('role', 'admin')->get();
        
        if ($adminUsers->count() === 0) {
            $this->error('No admin users found to send notifications to.');
            return 1;
        }

        $this->info("Sending notifications to {$adminUsers->count()} admin users...");

        $sentCount = 0;
        
        foreach ($adminUsers as $admin) {
            try {
                Mail::to($admin->email)->send(
                    new ExpiredMaterialsNotification($expiredMaterials, $expiringSoonMaterials, $admin)
                );
                
                $this->line("✓ Notification sent to {$admin->name} ({$admin->email})");
                $sentCount++;
                
            } catch (\Exception $e) {
                $this->error("✗ Failed to send notification to {$admin->name} ({$admin->email}): " . $e->getMessage());
            }
        }

        // Also send to users who own expired materials
        $materialOwners = collect()
            ->merge($expiredMaterials->pluck('created_by'))
            ->merge($expiringSoonMaterials->pluck('created_by'))
            ->unique()
            ->filter(); // Remove nulls

        if ($materialOwners->count() > 0) {
            $ownerUsers = User::whereIn('id', $materialOwners)->where('role', '!=', 'admin')->get();
            
            foreach ($ownerUsers as $owner) {
                // Get only this user's materials
                $userExpiredMaterials = $expiredMaterials->where('created_by', $owner->id);
                $userExpiringSoonMaterials = $expiringSoonMaterials->where('created_by', $owner->id);
                
                if ($userExpiredMaterials->count() + $userExpiringSoonMaterials->count() > 0) {
                    try {
                        Mail::to($owner->email)->send(
                            new ExpiredMaterialsNotification($userExpiredMaterials, $userExpiringSoonMaterials, $owner)
                        );
                        
                        $this->line("✓ Personal notification sent to {$owner->name} ({$owner->email})");
                        $sentCount++;
                        
                    } catch (\Exception $e) {
                        $this->error("✗ Failed to send notification to {$owner->name} ({$owner->email}): " . $e->getMessage());
                    }
                }
            }
        }

        $this->info("Notifications sent successfully to {$sentCount} recipients.");
        
        return 0;
    }
}
