<?php

use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Product\ProductsPriceResource;
use App\Models\Attribute;
use \App\Models\Product;
use App\Http\Controllers\Api\UserApiController;
use App\Models\DeliveryMethod;
use App\Models\ProductAttribute;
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
    $product = Product::find(117);

//    $category = \App\Models\Category::find(7);
    $category = $product->categories->first();

    dd($category);

    $breadcrumbs = [];
    while($category = $category->parent) {
        $breadcrumbs[] = [
            'title' => $category->name,
            'code' => $category->seo_url,
        ];
    }

    return $breadcrumbs;
});

Route::get('test2', function () {

    /**
     * /et-eos-soluta/minus-dolorem/
     *
     * et-eos-soluta
     * minus-dolorem
     */

    $category = new CategoryResource(
        \App\Models\Category::where('seo_url', 'minus-dolorem')
        ->where('parent_id', \App\Models\Category::where('seo_url', 'et-eos-soluta')
            ->where('parent_id', null)
            ->pluck('id')
            ->first()
        )->first()
    );

    return $category;

});

Route::get('test3', function () {
    $attr = \App\Models\Attribute::where('filterable', true)
        ->where('active', true)
        ->get();

    $arr = [];
    foreach ($attr as $item) {
        $arr[] = [
            'name' => $item->name,
            'value' => $item->value
        ];
    }
    dump($arr);
//   foreach ($orders as $order) {
//       $carts = \App\Models\Cart::where('cart_id', $order->cart_id)->with('product')->get();
//
//       foreach ($carts as $cart) {
//           dump($cart->product->name);
//       }
//
//   }
});

Route::get('user/favoriteProducts', [UserApiController::class, 'getFavoriteProducts']);

Auth::routes();

Route::get('/catalog/{category}/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
