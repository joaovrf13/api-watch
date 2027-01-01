<?php

namespace App\Console\Commands;

use App\Models\Monitor;
use App\Services\MonitorService;
use Illuminate\Console\Command;

class CheckMonitors extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'monitors:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check the availability of active monitors';

    /**
     * Execute the console command.
     */
    public function handle(MonitorService $service)
    {
        $monitors = Monitor::where('is_active', true)->get();

        foreach ($monitors as $monitor) {
            $service->check($monitor);
        }
    }
}
