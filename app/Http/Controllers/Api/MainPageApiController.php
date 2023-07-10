<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MainPromoBlock;
use App\Models\MenuPromoBlock;
use Illuminate\Http\Request;

class MainPageApiController extends Controller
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

    /**
     * Display the specified resource.
     */
//    public function show(City $city)
//    {
//        //
//    }
//
//    /**
//     * Update the specified resource in storage.
//     */
//    public function update(Request $request, City $city)
//    {
//        //
//    }
//
//    /**
//     * Remove the specified resource from storage.
//     */
//    public function destroy(City $city)
//    {
//        //
//    }
    public function getPromoblock(Request $request): false|\stdClass
    {
        $query = $request['query'];

        if (!$query)
            return false;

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
                    $outSlider->image_mobile = $slider->image_mobile;
                }
                $outSlider->title = $slider->header;
                $outSlider->link = $slider->link;
                $outSlider->tag = $slider->subheader;
                $result->slider[] = $outSlider;
            }
            return $result;
        }

        return false;
    }
}
