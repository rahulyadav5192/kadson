<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;
use App\Models\ServicePages;
use Swift_SmtpTransport;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
        Schema::defaultstringlength(191);
        Paginator::useBootstrap();
        
        // Ensure all required storage directories exist
        $this->ensureStorageDirectoriesExist();
        
        // Disable query logging in production for performance
        if (config('app.env') === 'production') {
            DB::connection()->disableQueryLog();
        }

        // Share frontend services list for header dropdown and services page sections
        try {
            $headerServices = collect();
            if (Schema::hasTable('service_pages')) {
                $headerServices = ServicePages::where('status', 1)
                    ->orderBy('order_no', 'ASC')
                    ->get();
            }
            View::share('headerServices', $headerServices);
        } catch (\Throwable $e) {
            View::share('headerServices', collect());
        }
        
        // Fix SSL certificate verification issue for SMTP
        // Modify transport before sending email
        Event::listen(MessageSending::class, function ($event) {
            try {
                $mailer = app('mailer');
                $swift = $mailer->getSwiftMailer();
                $transport = $swift->getTransport();
                
                if ($transport instanceof Swift_SmtpTransport) {
                    $transport->setStreamOptions([
                        'ssl' => [
                            'allow_self_signed' => true,
                            'verify_peer' => false,
                            'verify_peer_name' => false,
                        ],
                    ]);
                }
            } catch (\Exception $e) {
                // Silently fail if we can't modify transport
            }
        });
        
        // Also try to modify transport when mailer is resolved
        $this->app->resolving('mailer', function ($mailer) {
            try {
                $swift = $mailer->getSwiftMailer();
                $transport = $swift->getTransport();
                
                if ($transport instanceof Swift_SmtpTransport) {
                    $transport->setStreamOptions([
                        'ssl' => [
                            'allow_self_signed' => true,
                            'verify_peer' => false,
                            'verify_peer_name' => false,
                        ],
                    ]);
                }
            } catch (\Exception $e) {
                // Silently fail if we can't modify transport
            }
        });
    }

    /**
     * Ensure all required storage directories exist
     * Prevents "Failed to open stream: No such file or directory" errors
     * This is especially important when deploying to new servers or after clearing caches
     */
    protected function ensureStorageDirectoriesExist()
    {
        $directories = [
            storage_path('app/public'),
            storage_path('framework/cache/data'),
            storage_path('framework/sessions'),
            storage_path('framework/testing'),
            storage_path('framework/views'),
            storage_path('logs'),
        ];

        foreach ($directories as $directory) {
            if (!File::exists($directory)) {
                try {
                    // Create directory with recursive flag and proper permissions
                    File::makeDirectory($directory, 0755, true);
                    
                    // Also create a .gitignore file to keep the directory in git
                    $gitignorePath = $directory . '/.gitignore';
                    if (!File::exists($gitignorePath) && strpos($directory, 'views') !== false) {
                        File::put($gitignorePath, "*\n!.gitignore\n");
                    }
                } catch (\Exception $e) {
                    // Log error but don't break the application
                    // Use error_log for cases where Log might not be available yet
                    if (function_exists('error_log')) {
                        error_log("Laravel Storage: Failed to create directory: {$directory} - " . $e->getMessage());
                    }
                }
            } else {
                // Ensure directory is writable
                if (!is_writable($directory)) {
                    try {
                        chmod($directory, 0755);
                    } catch (\Exception $e) {
                        // Silently fail - permissions might be set by server
                    }
                }
            }
        }
    }
}
