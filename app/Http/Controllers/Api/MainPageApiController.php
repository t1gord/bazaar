<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Error;
use App\Models\MainPromoBlock;
use App\Models\MenuPromoBlock;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MainPageApiController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    public function getPromoBlock(Request $request): JsonResponse|\stdClass
    {
        $query = $request->input('query');
        $type = $query['type'] ?? false;

        if (!$query)
            return response()->json(['data' => 'empty']);

        if (!$type)
            return Error::empty('query.type');


        $result = new \stdClass();

        if ($query['type'] === 'main') {
            $promoBlock = MainPromoBlock::where('active', true)->first();
        } elseif($query['type'] === 'menu') {
            $promoBlock = MenuPromoBlock::where('active', true)->first();
        } else {
            $promoBlock = false;
        }


        if ($promoBlock) {
            $result->title = $promoBlock->title;
            $result->slider = [];
            foreach ($promoBlock->sliders as $slider) {
                $outSlider = new \stdClass();
                $outSlider->image = $slider->image;
                if ($query['type'] === 'main') {
                    $outSlider->imageMobile = $slider->image_mobile;
                }
                $outSlider->title = $slider->header;
                $outSlider->link = $slider->link;
                $outSlider->tag = $slider->subheader;
                $result->slider[] = $outSlider;
            }
            return $result;
        }

        return response()->json(false);
    }
}
