<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MainPromoBlock;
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
    public function getPromoblock(Request $request): false|string|\stdClass
    {
        $query = $request['query'];

        if (!$query)
            return false;

        $result = new \stdClass();
        $promoBlock = MainPromoBlock::where('id', '<>', 0)->first();
        if ($promoBlock) {
            $result->title = $promoBlock->title;
            $result->slider = [];
            foreach ($promoBlock->slider_mains as $slider) {
                $outSlider = new \stdClass();
                $outSlider->image = $slider->image;
                $outSlider->title = $slider->header;
                $outSlider->link = $slider->link;
                $outSlider->tag = $slider->subheader;
                $result->slider[] = $outSlider;
            }
            return $result;
        }
        return 'ok';
    }
}
