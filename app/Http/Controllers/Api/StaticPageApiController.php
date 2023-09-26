<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StaticPageShowRequest;
use App\Http\Resources\StaticPageResource;
use App\Models\StaticPage;
use Illuminate\Http\JsonResponse;

class StaticPageApiController extends ApiController
{

    public function show(StaticPageShowRequest $request): JsonResponse
    {
        if($request->input('query.id')) {
            $staticPage = StaticPage::find($request->input('query.id'));
        }else{
            $staticPage = StaticPage::where('code', $request->input('query.code'))->first();
        }
        return $this->sendResponse(new StaticPageResource($staticPage), 200);

    }
}
