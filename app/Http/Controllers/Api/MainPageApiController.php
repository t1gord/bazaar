<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Constants\ErrorCode;
use App\Http\Requests\MainPagePromoBlockRequest;
use App\Http\Resources\PromoBlockResource;
use App\Models\MainPromoBlock;
use App\Models\MenuPromoBlock;
use Illuminate\Http\JsonResponse;

class MainPageApiController extends ApiController
{

    /**
     * Получить промо-блок
     *
     * @param MainPagePromoBlockRequest $request
     * @return JsonResponse
     */
    public function getPromoBlock(MainPagePromoBlockRequest $request): JsonResponse
    {
        $type = $request->input('query.type');

        if ($type === 'main') {
            $promoBlock = MainPromoBlock::where('active', true)->with('sliders')->first();
        } elseif ($type === 'menu') {
            $promoBlock = MenuPromoBlock::where('active', true)->with('sliders')->first();
        } else {
            return $this->sendError('Promo Block was not found', ErrorCode::Exists, 404);
        }

        return $this->sendResponse(
            new PromoBlockResource($promoBlock)
        );

    }
}
