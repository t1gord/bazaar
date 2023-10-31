<?php

namespace App\Http\Resources;

use App\Models\Requisite;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Requisite
 */
class RequisiteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'legalAddress' => $this->legal_address,
            'actualAddress1' => $this->actual_address_one,
            'actualAddress2' => $this->actual_address_two,
            'inn' => $this->inn,
            'ogrn' => $this->ogrn,
            'rs' => $this->rs,
            'bank' => $this->bank,
            'bik' => $this->bik,
            'ks' => $this->ks,
        ];
    }
}
