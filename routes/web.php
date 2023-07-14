<?php

use App\Http\Resources\Category\CategoryCollection;
use App\Models\Category;
use App\Models\DeliveryMethod;
use App\Models\MainPromoBlock;
use App\Models\Product;
use App\Models\Media;
use App\Models\User;
use App\Models\UsersJwtToken;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\File;
use App\Helper\JWToken;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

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

    $res = Product::query()->where('id', 3)->with(['products', 'descendants', 'descendants.products'])->paginate(5)->toArray();

    return $res;

//    foreach ($media as $item) {
//        $img = Media::find($item->media_id);
//        $media_path[] = $img->path . $img->file_name;
//    }
//
//    dump($media_path);
//
//    $contents = Storage::get('public/images/catalog/11.png');
//
//    $path = Storage::path('public/images/catalog/11.png'); // абсолютный путь к файлу на сервере

    // автоматическая потоковая передача файла с сохранением в указанном месте.
    // Расширение файла будет определено путем проверки MIME-типа файла
    // По умолчанию метод putFile генерирует уникальный идентификатор, который будет служить именем файла
//    $file = Storage::disk('public')->putFile('photos', new File($path));

//    $size = Storage::size('public/images/catalog/11.png'); // размер файла
//    $url = Storage::url('public/avatars/1.png'); // относительный путь к файлу от корня сайта (хоста)
//
//    dump($path);
//    echo asset($path); // абсолютная ссылка на файл с указанем хоста

});

Route::get('test2', function () {

    $item = DeliveryMethod::where('id', 1)->first();

    dump($item->delivery);

//    for ($i = 1; $i <= 5; $i++)
//    {
//        $token = new UsersJwtToken();
//        $token->user_id = $i;
//        $token->type = UsersJwtToken::TYPE_PRIMARY;
//        $token->save();
//
//        $payloadPrimary = [
//            'sub' => 'user',
//            'exp' => Carbon::now()->addDay()->timestamp,
//            'nbf' => Carbon::now()->subSecond()->timestamp,
//            'jti' => $token->id,
//            'userId' => $i,
//            'type' => UsersJwtToken::TYPE_PRIMARY
//        ];
//
//        $jwt = JWT::encode($payloadPrimary, env('JWT_KEY'), 'HS256');
//        $token->token = $jwt;
//        $tokenArr[] = $jwt;
//        $token->expire_at = $payloadPrimary['exp'];
//        $token->created_at = Carbon::now()->timestamp;;
//        $token->save();
//    }
//
//    dump($tokenArr);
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

Route::get('promo', function () {
   $slider = \App\Models\MainSlider::find(1);

   return $slider->promoBlock;
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
