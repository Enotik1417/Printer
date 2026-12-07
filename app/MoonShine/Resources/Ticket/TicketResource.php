<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Ticket;

use App\Models\Ticket;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\Laravel\Resources\ModelResource;

/**
 * @extends ModelResource<Ticket, TicketIndexPage, TicketFormPage, TicketDetailPage>
 */
class TicketResource extends ModelResource
{
    protected string $model = Ticket::class;

    protected string $title = 'Ticket';

    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            TicketIndexPage::class,
            TicketFormPage::class,
            TicketDetailPage::class,
        ];
    }
}
