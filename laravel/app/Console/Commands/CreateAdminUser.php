<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // app/Console/Commands/CreateAdminUser.php

        protected $signature = 'create:admin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating Admin User...');
        
        $name = $this->ask('Enter the Admin Name');
        $email = $this->ask('Enter the Admin Email');
        $password = $this->secret('Enter the Admin Password');
        
        // Validate inputs
        if (empty($name) || empty($email) || empty($password)) {
            $this->error('All fields are required!');
            return 1;
        }
        
        // Check if user already exists
        if (\App\Models\User::where('email', $email)->exists()) {
            $this->error('A user with this email already exists!');
            return 1;
        }
        
        try {
            // Create the admin user
            $user = \App\Models\User::create([
                'first_name' => explode(' ', $name)[0] ?? $name,
                'last_name' => explode(' ', $name)[1] ?? '',
                'username' => $name,
                'email' => $email,
                'role' => 'admin',
                'password' => \Hash::make($password),
            ]);
            
            $this->info('Admin user created successfully!');
            $this->info('Email: ' . $email);
            $this->info('You can now login with these credentials.');
            
            return 0;
        } catch (\Exception $e) {
            $this->error('Failed to create admin user: ' . $e->getMessage());
            return 1;
        }
    }
}
