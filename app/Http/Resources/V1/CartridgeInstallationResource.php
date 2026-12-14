<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartridgeInstallationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'printer_id' => $this->printer_id,
            'cartridge_id' => $this->cartridge_id,
            'installed_at' => $this->installed_at,
            'removed_at' => $this->removed_at,

              'printer' => new PrinterResource($this->whenLoaded('printer')),

            'cartridge' => new CartridgeResource($this->whenLoaded('cartridge')),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}