<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Employees;

use App\Models\Employee;
use App\MoonShine\Resources\Employees\EmployeesDetailPage;
use App\MoonShine\Resources\Employees\EmployeesFromPage;
use App\MoonShine\Resources\Employees\EmployeesIndexPage;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\Laravel\Resources\ModelResource;

/**
 * @extends ModelResource<Employee, EmployeesIndexPage, EmployeesFromPage, EmployeesDetailPage>
 */
class EmployeesResourcePage extends ModelResource
{
    protected string $model = Employee::class;

    protected string $title = 'Сотрудники';

    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            EmployeesIndexPage::class,
            EmployeesFromPage::class,
            EmployeesDetailPage::class,
        ];
    }
}

