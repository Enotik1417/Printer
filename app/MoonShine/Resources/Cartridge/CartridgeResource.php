<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Cartridge;

use App\Models\Cartridges;
use App\MoonShine\Resources\Cartridge\Pages\CartridgeDetailPage;
use App\MoonShine\Resources\Cartridge\Pages\CartridgeFormPage;
use App\MoonShine\Resources\Cartridge\Pages\CartridgeIndexPage;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\Laravel\Resources\ModelResource;

/**
 * @extends ModelResource<Cartridges, CartridgeIndexPage, CartridgeFormPage, CartridgeDetailPage>
 */
class CartridgeResource extends ModelResource
{
    protected string $model = Cartridges::class;

    protected string $title = 'Cartridge';

    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            CartridgeIndexPage::class,
            CartridgeFormPage::class,
            CartridgeDetailPage::class,
        ];
    }
}
