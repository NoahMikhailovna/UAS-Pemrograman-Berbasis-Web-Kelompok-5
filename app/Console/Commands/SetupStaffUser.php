<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SetupStaffUser extends Command
{
    // The name and signature of the console command.
    //
    // @var string
    protected $signature = 'setup:staff-user {email}';

    // The console command description.
    //
    // @var string
    protected $description = 'Setup a user as staff with access to manage all content modules';

    // Execute the console command.
    public function handle()
    {
        $email = $this->argument('email');
        
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("User dengan email '{$email}' tidak ditemukan.");
            return 1;
        }
        
        // All available modules
        $modules = [
            'destinations',
            'accommodations',
            'culinary',
            'packages',
            'events',
            'souvenirs',
            'gallery',
        ];
        
        $user->update([
            'role' => 'staff',
            'managed_modules' => $modules,
        ]);
        
        $this->info("✓ User '{$email}' berhasil diatur sebagai staff.");
        $this->line("✓ ALLOW: " . implode(', ', $modules));
        
        return 0;
    }
}
