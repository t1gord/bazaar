<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Colors;
use Illuminate\Database\Eloquent\Collection;

class ColorsController extends Controller
{
    /**
     * @return Collection
     */
    public function index(): Collection
    {
        return Colors::all();
    }
}
