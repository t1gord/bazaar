<?php

namespace App\MoonShine\Resources;

use MoonShine\Resources\MoonShineUserResource;

class BazaarMoonShineUserResource extends MoonShineUserResource
{

    public function search(): array
    {
        return ['id', 'name', 'email'];
    }

}
