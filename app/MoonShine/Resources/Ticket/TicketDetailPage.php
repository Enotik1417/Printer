<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Ticket;

use App\MoonShine\Resources\Cartridge\CartridgeResource;
use App\MoonShine\Resources\Employees\EmployeesResourcePage;
use App\MoonShine\Resources\Printer\PrinterResource;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\Support\ListOf;
use MoonShine\UI\Components\Table\TableBuilder;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use Throwable;

/**
 * @extends DetailPage<TicketResource>
 */
class TicketDetailPage extends DetailPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make(),
            BelongsTo::make('Заявитель', 'applicant', 'full_name', EmployeesResourcePage::class),
            BelongsTo::make('Специалист', 'specialist', 'full_name', EmployeesResourcePage::class),
            BelongsTo::make('Принтер', 'printer', 'serial_number', PrinterResource::class),
            BelongsTo::make('Установленный картридж', 'installedCartridge', 'serial_number', CartridgeResource::class),
            BelongsTo::make('Снятый картридж', 'removedCartridge', 'serial_number', CartridgeResource::class),
            Date::make('Дата и время поломки', 'broken_at')->format('d.m.Y H:i'),
            Date::make('Дата и время закрытия', 'closed_at')->format('d.m.Y H:i'),
            Text::make('Описание поломки', 'problem_description'),
            Text::make('Выполненная работа', 'work_done'),
            Text::make('Статус заявки', 'status'),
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
