<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $notificacionesSinLeer = 0;
            $chatsSinLeer = 0;

            if (Auth::check()) {
                $user = Auth::user();
                $userId = $user->id;

                if ($user->email !== 'admin@sata.com' && Schema::hasTable('group_user')) {
                    $colUser = Schema::hasColumn('group_user', 'User_id') ? 'User_id' : 'user_id';
                    if (!DB::table('group_user')->where($colUser, $userId)->exists()) {
                        $primerAlumno = DB::table('group_user')->value($colUser);
                        if ($primerAlumno) {
                            $userId = $primerAlumno;
                        }
                    }
                }

                if (Schema::hasTable('notification_deliveries')) {
                    $notificacionesSinLeer = DB::table('notification_deliveries')
                        ->where('User_id', $userId)
                        ->where('Status', false)
                        ->count();
                }

                if (Schema::hasTable('messages')) {
                    $chatsSinLeer = DB::table('messages')
                        ->where('User_id', $userId)
                        ->where('IsRead', false)
                        ->count();
                }
            }

            $view->with([
                'notificacionesSinLeer' => $notificacionesSinLeer,
                'chatsSinLeer'          => $chatsSinLeer,
            ]);
        });
    }
}