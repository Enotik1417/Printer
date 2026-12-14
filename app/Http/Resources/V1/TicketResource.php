<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
             'id' => $this->id,
            'applicant_id' => $this->applicant_id,
            'specialist_id' => $this->specialist_id,
            'printer_id' => $this->printer_id,
            'installed_cartridge_id' => $this->installed_cartridge_id,
            'removed_cartridge_id' => $this->removed_cartridge_id,
            'broken_at' => $this->broken_at,
            'closed_at' => $this->closed_at,
            'problem_description' => $this->problem_description,
            'work_done' => $this->work_done,
            'status' => $this->status,

            'applicant' => $this->applicant
                ? new EmployeeResource($this->applicant)
                : null,

            'specialist' => $this->specialist
                ? new EmployeeResource($this->specialist)
                : null,

            'printer' => $this->printer
                ? new PrinterResource($this->printer)
                : null,

            'installed_cartridge' => $this->installedCartridge
                ? new CartridgeResource($this->installedCartridge)
                : null,

            'removed_cartridge' => $this->removedCartridge
                ? new CartridgeResource($this->removedCartridge)
                : null,

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
