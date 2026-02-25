<?php

namespace App\Console\Commands;
use App\Http\Controllers\Machinery_Management\Machinery_Schedule_Controller;
use Illuminate\Console\Command;

class ScheduleAlertCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'schedule:alerts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send maintenance schedule alerts';

    /**
     * Execute the console command.
     */
      public function handle()
    {
        app(Machinery_Schedule_Controller::class)->taskOverdueStatusCron();

        $this->info('Schedule alert cron executed');
    }
}
