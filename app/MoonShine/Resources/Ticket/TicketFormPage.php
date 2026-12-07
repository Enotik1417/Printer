<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Ticket;

use App\MoonShine\Resources\Cartridge\CartridgeResource;
use App\MoonShine\Resources\Employees\EmployeesResourcePage;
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
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Textarea;
use Throwable;

/**
 * @extends FormPage<TicketResource>
 */
class TicketFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                BelongsTo::make('Заявитель', 'applicant', 'full_name', EmployeesResourcePage::class)
                    ->required(),
                BelongsTo::make('Специалист', 'specialist', 'full_name', EmployeesResourcePage::class)
                    ->nullable(),
                BelongsTo::make('Принтер', 'printer', 'serial_number', PrinterResource::class)
                    ->required(),
                BelongsTo::make('Установленный картридж', 'installedCartridge', 'serial_number', CartridgeResource::class)
                    ->nullable(),
                BelongsTo::make('Снятый картридж', 'removedCartridge', 'serial_number', CartridgeResource::class)
                    ->nullable(),
                Date::make('Дата и время поломки', 'broken_at')
                    ->withTime()
                    ->required(),
                Date::make('Дата и время закрытия', 'closed_at')
                    ->withTime()
                    ->nullable(),
                Textarea::make('Описание поломки', 'problem_description')
                    ->required(),
                Textarea::make('Выполненная работа', 'work_done')
                    ->nullable(),
                Select::make('Статус заявки', 'status')
                    ->options([
                        'new' => 'Новая (new)',
                        'in_progress' => 'В работе (in_progress)',
                        'completed' => 'Выполнена (completed)',
                    ])
                    ->default('new')
                    ->required(),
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
            'applicant_id'           => ['required', 'integer', 'exists:employees,id'],
            'specialist_id'          => ['nullable', 'integer', 'exists:employees,id'],
            'printer_id'             => ['required', 'integer', 'exists:printers,id'],
            'installed_cartridge_id' => ['nullable', 'integer', 'exists:cartridges,id'],
            'removed_cartridge_id'   => ['nullable', 'integer', 'exists:cartridges,id'],
            'broken_at'              => ['required', 'date'],
            'closed_at'              => ['nullable', 'date'],
            'problem_description'    => ['required', 'string'],
            'work_done'              => ['nullable', 'string'],
            'status'                 => ['required', 'in:new,in_progress,completed'],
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
