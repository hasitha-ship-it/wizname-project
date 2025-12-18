<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmail extends Command
{
    protected $signature = 'test:email';
    protected $description = 'Test email configuration';

    public function handle()
    {
        try {
            Mail::raw('This is a test email from WizName', function ($message) {
                $message->to('hasitha@codewox.com')
                        ->subject('Test Email from WizName');
            });
            
            $this->info('✅ Email sent successfully!');
        } catch (\Exception $e) {
            $this->error('❌ Email failed: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
        }
    }
}
