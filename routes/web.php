<?php

use App\Http\Resources\Category\CategoryResource;
use \App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;

use App\Helper\JWToken;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('test', function () {

    $product = \App\Models\Product::find(5422);

    $discountPrice = $product->discountPrices()->whereNull('discount')->firstOrCreate();

    $discountPrice->update(
        ['opt_price' => 5000, 'condition' => 30]
    );

    return $product->discountPrices;

//    $productsQuery = Product::query();
//
//    $filter = [
//        'radio' => [
////            'aut' => 'maxime'
//        ],
//        'checkbox' => [
//            'Цвет' => ['синий', 'красный', 'черный'],
//            'Страна' => ['Турция']
//        ],
//        'range' => [
//            'basePrice' => [100, 4000]
//        ],
//        'switch' => [
//            'discountPrice' => true
//        ]
//    ];
//
//    foreach ($filter as $filterType => $filterItem) {
//        switch ($filterType) {
//            case 'radio':
//                foreach ($filterItem as $propertyName => $propertyValue) {
//                    $productsQuery = $productsQuery->where(function ($query) use ($propertyName, $propertyValue) {
//                        $query
//                            ->whereRelation('attributes.attribute', 'name', $propertyName)
//                            ->whereRelation('attributes.attributeValue', 'value', $propertyValue);
//                    });
//                }
//                break;
//            case 'checkbox':
//                foreach ($filterItem as $propertyName => $propertyValues) {
//                    $productsQuery = $productsQuery->where(function ($query) use ($propertyName, $propertyValues) {
//                        foreach ($propertyValues as $propertyValue) {
//                            $query
//                                ->orWhere(function ($query) use ($propertyName, $propertyValue) {
//                                    $query
//                                        ->whereRelation('attributes.attribute', 'name', $propertyName)
//                                        ->whereRelation('attributes.attributeValue', 'value', $propertyValue);
//                                }
//                                );
//                        }
//                    });
//                }
//                break;
//            case 'range':
//                foreach ($filterItem as $propertyName => $propertyValues) {
//                    if ($propertyName == 'basePrice') {
//                        $productsQuery = $productsQuery
//                            ->where(function ($query) use ($propertyValues) {
//                                $query
//                                    ->where('base_price', '>=', $propertyValues[0])
//                                    ->where('base_price', '<=', $propertyValues[1]);
//                            });
//                    } else {
//                        $productsQuery = $productsQuery
//                            ->where(function ($query) use ($propertyName, $propertyValues) {
//                                $query
//                                    ->whereRelation('attributes.attribute', 'name', $propertyName)
//                                    ->whereRelation('attributes.attributeValue', 'value', '>', $propertyValues[0])
//                                    ->whereRelation('attributes.attributeValue', 'value', '<', $propertyValues[1]);
//                            });
//                    }
//                }
//                break;
//            case 'switch':
//                foreach ($filterItem as $propertyName => $propertyValue) {
//                    if ($propertyName == 'discountPrice')
//                        $propertyName = 'personalDiscount';
//
//                    if ($propertyValue === true) {
//                        $productsQuery = $productsQuery->has($propertyName);
//                    } else {
//                        $productsQuery = $productsQuery->doesntHave($propertyName);
//                    }
//                }
//                break;
//        }
//    }
//
//    return \App\Http\Resources\Product\CategoryProductResource::collection($productsQuery->get());
});

Route::get('test2', function () {

    /**
     * /et-eos-soluta/minus-dolorem/
     *
     * et-eos-soluta
     * minus-dolorem
     */

    $category = new CategoryResource(
        Category::where('seo_url', 'minus-dolorem')
            ->where('parent_id', Category::where('seo_url', 'et-eos-soluta')
                ->where('parent_id', null)
                ->pluck('id')
                ->first()
            )->first()
    );

    return $category;

});

Route::get('test3', function () {
    $products = Category::find(3)->products;

    $colors = [];
    foreach ($products as $product) {
        $colorAttr = $product->attributes()->where('attribute_id', 3)->first();

        $color = ($colorAttr) ? $colorAttr->attributeValue->value : false;

        if ($color) {
            $colors[] = [
                'title' => $product->name,
                'code' => $product->seo_url,
                'image' => optional($product->images()->first())->image_path,
                'color' => $color
            ];
        }

    }

    return $colors;
});

Route::get('test4', function () {
    $menuSeoFilterCategories = \App\Models\MenuSeoFilterCategory::all();

    $menuFilters = new Collection;

    foreach ($menuSeoFilterCategories as $item) {
        $menuFilters = $menuFilters->push($item->seoFilter);
    }

    dd($menuFilters);

    return $item->seoFilter;
});

Auth::routes();

Route::get('/catalog/{category}/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::get('/testOrder', function () {

    $user = \App\Models\User::find(2);
    $user_id = $user->id;
    $orders = Order::where('user_id', $user_id)->get();
    $products = collect();
    foreach ($orders as $order) {
//        dd($order->products());
        $products = $products->merge($order->products()->map(fn(Product $product) => [
            'id' => $product->id,
            'name' => $product->name,
            'product_price' => $product->base_price,
            'quantity' => $order->carts->where('product_id', $product->id)->first()->quantity,
        ]
        )
        );
    }

    foreach ($products as $product) {
        dd($product);
    };
});
