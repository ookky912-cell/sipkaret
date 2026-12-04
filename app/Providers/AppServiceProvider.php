<?php

namespace App\Providers;

use App\Models\ChatMessage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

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
        Carbon::setLocale('id');

        if ($this->app->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.dashboard', function (BladeView $view): void {
            $userId = Auth::id();
            $unreadChatCount = 0;

            if ($userId && Schema::hasTable('chat_messages') && Schema::hasTable('chat_conversations')) {
                $unreadChatCount = ChatMessage::query()
                    ->whereNull('read_at')
                    ->where('sender_id', '!=', $userId)
                    ->whereHas('conversation', function ($query) use ($userId): void {
                        $query->where('petani_id', $userId)
                            ->orWhere('pengepul_id', $userId);
                    })
                    ->count();
            }

            $view->with('unreadChatCount', $unreadChatCount);
        });
    }
}
