<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StaticBlockShowRequest;
use App\Http\Resources\StaticBlockResource;
use App\Models\StaticBlock;
use Illuminate\Http\JsonResponse;

class StaticBlockApiController extends ApiController
{

    public function show(StaticBlockShowRequest $request): JsonResponse
    {
        if ($request->input('query.id')) {
            $staticBlock = StaticBlock::find($request->input('query.id'));
        } else {
            $staticBlock = StaticBlock::where('code', $request->input('query.code'))->first();
        }
        
        return $this->sendResponse(new StaticBlockResource($staticBlock));
    }
}
