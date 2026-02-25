<?php

namespace App\Console\Commands;
use App\Http\Controllers\Policy_Management\Policy_Assign_Controller;
use Illuminate\Console\Command;

class PolicyAssignCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'policyassign:alert';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send Policy Assign alert';

    /**
     * Execute the console command.
     */
      public function handle()
    {
        app(Policy_Assign_Controller::class)->task_expire_status_update();

        $this->info('Policy Assign alert cron executed');
    }
}
