<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\CartridgeInstallations;

use App\MoonShine\Resources\Cartridge\CartridgeResource;
use App\MoonShine\Resources\Printer\PrinterResource;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Contracts\UI\FormBuilderContract;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\Support\ListOf;
use MoonShine\UI\Components\FormBuilder;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\ID;
use Throwable;

/**
 * @extends FormPage<CartridgeInstallationsResource>
 */
class CartridgeInstallationsFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                BelongsTo::make('Принтер', 'printer', 'serial_number', PrinterResource::class)
                    ->required(),
                BelongsTo::make('Картридж', 'cartridge', 'serial_number', CartridgeResource::class)
                    ->required(),
                Date::make('Дата установки', 'installed_at')
                    ->withTime()
                    ->required(),
                Date::make('Дата снятия', 'removed_at')
                    ->withTime()
                    ->nullable(),
            ]),
        ];
    }

    protected function buttons(): ListOf
    {
        return parent::buttons();
    }

    protected function formButtons(): ListOf
    {
        return parent::formButtons();
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'printer_id'   => ['required', 'integer', 'exists:printers,id'],
            'cartridge_id' => ['required', 'integer', 'exists:cartridges,id'],
            'installed_at' => ['required', 'date'],
            'removed_at'   => ['nullable', 'date', 'after_or_equal:installed_at'],
        ];
    }

    /**
     * @param  FormBuilder  $component
     *
     * @return FormBuilder
     */
    protected function modifyFormComponent(FormBuilderContract $component): FormBuilderContract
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
