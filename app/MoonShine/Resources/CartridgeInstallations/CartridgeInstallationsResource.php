<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\CartridgeInstallations;

use App\Models\CartridgeInstallation;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\Laravel\Resources\ModelResource;

/**
 * @extends ModelResource<CartridgeInstallation, CartridgeInstallationsIndexPage, CartridgeInstallationsFormPage, CartridgeInstallationsDetailPage>
 */
class CartridgeInstallationsResource extends ModelResource
{
    protected string $model = CartridgeInstallation::class;

    protected string $title = 'Installations';

    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            CartridgeInstallationsIndexPage::class,
            CartridgeInstallationsFormPage::class,
            CartridgeInstallationsDetailPage::class,
        ];
    }
}
