<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class OptimizeAll extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'optimize:all';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Optimize Laravel application by caching routes, config, views, and events';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Starting optimization...');

        // Cache routes
        $this->info('Caching routes...');
        $this->call('route:cache');

        // Cache config
        $this->info('Caching config...');
        $this->call('config:cache');

        // Cache views
        $this->info('Caching views...');
        $this->call('view:cache');

        // Cache events (if available in Laravel version)
        try {
            $this->info('Caching events...');
            $this->call('event:cache');
        } catch (\Exception $e) {
            $this->warn('Event caching not available in this Laravel version, skipping...');
        }

        // Run optimize command
        $this->info('Running optimize...');
        $this->call('optimize');

        $this->info('Optimization complete!');
        return 0;
    }
}
