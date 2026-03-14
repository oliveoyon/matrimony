<?php

namespace App\Providers;

use App\Models\GeneralSetting;
use App\Services\MessageCounterService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(125);

        View::composer('*', function ($view): void {
            $generalSettings = null;
            $unreadMessagesCount = 0;

            if (Schema::hasTable('general_settings')) {
                $generalSettings = GeneralSetting::first();
            }

            if (auth()->check()
                && Schema::hasTable('messages')
                && Schema::hasTable('conversation_user')) {
                $unreadMessagesCount = app(MessageCounterService::class)->unreadTotal(auth()->user());
            }

            $view->with('generalSettings', $generalSettings)
                ->with('unreadMessagesCount', $unreadMessagesCount);
        });
    }
}
