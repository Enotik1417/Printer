<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Employees;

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
use MoonShine\UI\Fields\Password;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;
use Throwable;

/**
 * @extends FormPage<EmployeesResourcePage>
 */
class EmployeesFromPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Логин', 'login')
                    ->required(),
                Password::make('Пароль', 'password')
                    ->when(
                        fn () => $this->getItem()?->getKey() === null,
                        fn (Password $field) => $field->required(),
                        fn (Password $field) => $field->nullable()
                    ),
                Text::make('ФИО', 'full_name')
                    ->required(),
                Select::make('Роль', 'role')
                    ->options([
                        'user' => 'Пользователь (user)',
                        'specialist' => 'Специалист (specialist)',
                    ])
                    ->default('user')
                    ->required(),
                Text::make('Офис / Кабинет', 'office')
                    ->required(),
                Number::make('Номер рабочего места', 'workplace_number')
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
            'login' => [
                'required',
                'string',
                'max:100',
                Rule::unique('employees', 'login')->ignore($item->getKey()),
            ],
            'password' => [
                $item->getKey() ? 'nullable' : 'required',
                'string',
                'min:6',
                'max:255',
            ],
            'full_name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'in:user,specialist'],
            'office' => ['required', 'string', 'max:50'],
            'workplace_number' => ['required', 'integer'],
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
