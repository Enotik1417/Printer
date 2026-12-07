<?php

declare(strict_types=1);

namespace App\Providers;

use App\MoonShine\Resources\Cartridge\CartridgeResource;
use App\MoonShine\Resources\CartridgeInstallations\CartridgeInstallationsResource;
use App\MoonShine\Resources\Employees\EmployeesResourcePage;
use App\MoonShine\Resources\MoonShineUser\MoonShineUserResource;
use App\MoonShine\Resources\MoonShineUserRole\MoonShineUserRoleResource;
use App\MoonShine\Resources\Printer\PrinterResource;
use App\MoonShine\Resources\Ticket\TicketResource;
use Illuminate\Support\ServiceProvider;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;
use MoonShine\Laravel\DependencyInjection\MoonShineConfigurator;

class MoonShineServiceProvider extends ServiceProvider
{
    /**
     * @param  CoreContract<MoonShineConfigurator>  $core
     */
    public function boot(CoreContract $core): void
    {
        $core
            ->resources([
                MoonShineUserResource::class,
                MoonShineUserRoleResource::class,
                PrinterResource::class,
                CartridgeResource::class,
                EmployeesResourcePage::class,
                TicketResource::class,
                CartridgeInstallationsResource::class,
            ])
            ->pages([
                ...$core->getConfig()->getPages(),
            ]);
    }
}
