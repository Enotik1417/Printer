<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Printer\Pages;

use App\MoonShine\Resources\Printer\PrinterResource;
use Illuminate\Validation\Rule;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Contracts\UI\FormBuilderContract;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\Support\ListOf;
use MoonShine\UI\Components\FormBuilder;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;
use Throwable;

/**
 * @extends FormPage<PrinterResource>
 */
class PrinterFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Бренд', 'brand')
                    ->required(),
                Text::make('Модель', 'model')
                    ->required(),
                Text::make('Серийный номер', 'serial_number')
                    ->required(),
                Select::make('Статус', 'status')
                    ->options([
                        'in_stock' => 'На складе (in_stock)',
                        'occupied' => 'Занят (occupied)',
                    ])
                    ->default('in_stock')
                    ->required(),
                Select::make('Состояние', 'condition_status')
                    ->options([
                        'working' => 'Рабочий (working)',
                        'broken' => 'Сломан (broken)',
                    ])
                    ->default('working')
                    ->required(),
                Text::make('Офис / Кабинет', 'office')
                    ->nullable(),
                Number::make('Номер рабочего места', 'workplace_number')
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
            'brand' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'serial_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('printers', 'serial_number')->ignore($item->getKey()),
            ],
            'status' => ['required', 'in:occupied,in_stock'],
            'condition_status' => ['required', 'in:working,broken'],
            'office' => ['nullable', 'string', 'max:50'],
            'workplace_number' => ['nullable', 'integer'],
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
