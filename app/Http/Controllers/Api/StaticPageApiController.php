<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StaticPageShowRequest;
use App\Http\Resources\StaticPageResource;
use App\Models\StaticPage;
use Illuminate\Http\JsonResponse;

class StaticPageApiController extends ApiController
{
    /**
     * @param StaticPageShowRequest $request
     * @return JsonResponse
     */
    public function show(StaticPageShowRequest $request): JsonResponse
    {
        if ($request->input('query.id')) {
            return $this->sendResponse(
                new StaticPageResource(StaticPage::find($request->input('query.id'))));
        }

        return $this->sendResponse(
            new StaticPageResource(StaticPage::where('code', $request->input('query.code'))->first()));
    }
}
