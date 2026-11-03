<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateError extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'error:generate';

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
        report('Report error');

        \Http::get('/error');
    }
}
