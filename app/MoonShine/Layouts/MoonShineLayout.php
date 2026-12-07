<?php

declare(strict_types=1);

namespace App\MoonShine\Layouts;

use App\MoonShine\Resources\Employees\EmployeesResourcePage;
use App\MoonShine\Resources\CartridgeInstallations\CartridgeInstallationsResource;
use App\MoonShine\Resources\Ticket\TicketResource;
use App\MoonShine\Resources\Cartridge\CartridgeResource;
use App\MoonShine\Resources\Printer\PrinterResource;
use MoonShine\ColorManager\ColorManager;
use MoonShine\ColorManager\Palettes\PurplePalette;
use MoonShine\Contracts\ColorManager\ColorManagerContract;
use MoonShine\Contracts\ColorManager\PaletteContract;
use MoonShine\Laravel\Layouts\AppLayout;
use MoonShine\MenuManager\MenuItem;

final class MoonShineLayout extends AppLayout
{
    /**
     * @var null|class-string<PaletteContract>
     */
    protected ?string $palette = PurplePalette::class;

    protected function assets(): array
    {
        return [
            ...parent::assets(),
        ];
    }

  protected function menu(): array
{
    return [
        ...parent::menu(),
        MenuItem::make(PrinterResource::class, 'Printers'),
        MenuItem::make(CartridgeResource::class, 'Cartridge'),
        MenuItem::make(EmployeesResourcePage::class, 'Employees'),
        MenuItem::make(TicketResource::class, 'Ticket'),
        MenuItem::make(CartridgeInstallationsResource::class, 'CartridgeInstallations'),
    ];
}


    /**
     * @param ColorManager $colorManager
     */
    protected function colors(ColorManagerContract $colorManager): void
    {
        parent::colors($colorManager);

        // $colorManager->primary('#00000');
    }
}
