<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\CartridgeInstallations;

use App\MoonShine\Resources\Cartridge\CartridgeResource;
use App\MoonShine\Resources\Printer\PrinterResource;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\Support\ListOf;
use MoonShine\UI\Components\Table\TableBuilder;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\ID;
use Throwable;

/**
 * @extends DetailPage<CartridgeInstallationsResource>
 */
class CartridgeInstallationsDetailPage extends DetailPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make(),
            BelongsTo::make('РџСЂРёРЅС‚РµСЂ', 'printer', 'serial_number', PrinterResource::class),
            BelongsTo::make('РљР°СЂС‚СЂРёРґР¶', 'cartridge', 'serial_number', CartridgeResource::class),
            Date::make('Р”Р°С‚Р° СѓСЃС‚Р°РЅРѕРІРєРё', 'installed_at')->format('d.m.Y H:i'),
            Date::make('Р”Р°С‚Р° СЃРЅСЏС‚РёСЏ', 'removed_at')->format('d.m.Y H:i'),
        ];
    }

    protected function buttons(): ListOf
    {
        return parent::buttons();
    }

    /**
     * @param  TableBuilder  $component
     *
     * @return TableBuilder
     */
    protected function modifyDetailComponent(ComponentContract $component): ComponentContract
    {
        return $component;
    }

    /**
     * @return list<ComponentContract>
     * @throws Throwable
     */
    protected function topLayer(): array
    {
        return [
            ...parent::topLayer(),
        ];
    }

    /**
     * @return list<ComponentContract>
     * @throws Throwable
     */
    protected function mainLayer(): array
    {
        return [
            ...parent::mainLayer(),
        ];
    }

    /**
     * @return list<ComponentContract>
     * @throws Throwable
     */
    protected function bottomLayer(): array
    {
        return [
            ...parent::bottomLayer(),
        ];
    }   
}
