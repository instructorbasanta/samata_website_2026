<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Contact;
use Illuminate\Contracts\Events\Dispatcher;
use JeroenNoten\LaravelAdminLte\Events\BuildingMenu;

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
    public function boot(Dispatcher $events): void
    {
        Paginator::useBootstrapFour();

        $events->listen(BuildingMenu::class, function (BuildingMenu $event) {
            $pending = Contact::pending()->count();

            $event->menu->addAfter('gallery', [
                'text'        => 'Contact Messages',
                'url'         => 'admin/contacts',
                'icon'        => 'fas fa-fw fa-envelope',
                'label'       => $pending ?: null, // hidden when there is nothing pending
                'label_color' => 'danger',
            ]);
        });
    }
}
