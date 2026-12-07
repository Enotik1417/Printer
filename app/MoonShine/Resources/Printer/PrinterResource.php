<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Printer;

use Illuminate\Database\Eloquent\Model;
use App\MoonShine\Resources\Printer\PrinterResource;

use App\Models\Printer;
use App\MoonShine\Resources\Printer\Pages\PrinterIndexPage;
use App\MoonShine\Resources\Printer\Pages\PrinterFormPage;
use App\MoonShine\Resources\Printer\Pages\PrinterDetailPage;

use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Contracts\Core\PageContract;

/**
 * @extends ModelResource<Printer, PrinterIndexPage, PrinterFormPage, PrinterDetailPage>
 */
class PrinterResource extends ModelResource
{
    protected string $model = Printer::class;

    protected string $title = 'Printers';
    
    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            PrinterIndexPage::class,
            PrinterFormPage::class,
            PrinterDetailPage::class,
        ];
    }
}
