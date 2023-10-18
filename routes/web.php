<?php

use App\Enums\OrderStatus;
use App\Enums\UserType;
use App\Http\Resources\Attribute\ProductAttributeResource;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\UserNotificationText;
use Illuminate\Support\Facades\Route;
use App\Helper\JWToken;
use App\Models\Attribute;
use App\Helpers\Constants\CoreValue;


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

Route::get('test', function (Request $request) {
    $order = new \App\Models\Order();
    dd($order->id);
});

Route::get('test2', function () {
    $soc = \App\Models\Social::find(1);

    return $soc->updateOrCreate([]);
});

Route::get('test3', function () {
//    $seoFilters = \App\Models\SeoFilterCategory::all();
//
//    $return = [];
//
//    foreach ($seoFilters as $seoFilter) {
//        $url = '';
//
//        if ($seoFilter->category_id) {
//            $filterCategory = Category::where('id', $seoFilter->category_id)->first();
//            if ($filterCategory) {
//                $categoryUrl = optional($filterCategory->url)->url;
//
//                if ($categoryUrl) {
//                    $url .= $categoryUrl . '/';
//                }
//            }
//
//        }
//
//        $url .= $seoFilter->seo_url;
//
//        $seoFilter->url()->updateOrCreate(
//            [],
//            ['url' => $url]
//        );
//
//        $return[] = $seoFilter->url;
//    }
//
//
//    return $return;

});

Route::get('categoryProducts', function () {
    $category = Category::where('id', 5)->with(['descendants', 'products'])->first();

    $products = $category->products();

    foreach ($category->descendants as $category) {
        $products = $products->union($category->products());
    }

    dump($products->get());
});

Route::get('test4', function () {
    $city = 'Старый Оскол';

    return \App\Models\City::where('name', 'like', $city . '%')->first();
});

Route::get('testUser', function () {
    $user = User::find(1);

    $ds = $user->deliveryMethods;

    dump($ds);

    dd($ds->contains('default', true));

    foreach ($ds as $d) {
        $d->update(['default' => false]);
    }

    return $ds;
});


Route::get('className', function () {


});


Route::get('testMoySklad', function () {

    $user = User::find(1);

    $ms = new \Evgeek\Moysklad\MoySklad(
        credentials: [config('services.mysklad.login'), config('services.mysklad.password')],
        formatter: new \Evgeek\Moysklad\Formatters\StdClassFormat(),
        requestSenderFactory: new \Evgeek\Moysklad\Http\GuzzleSenderFactory(retries: 3, exceptionTruncateAt: 4000)
    );

//    $counterpartyId = '1f8a0b5f-61bc-11ee-0a80-02f800156597';
    $counterpartyId = $user->moysklad_id;
    $organizationId = 'a9b9b350-4127-11e8-9109-f8fc000b6944';
    $counterparty = false;
    $organization = false;

    /**
     * Получение контрагента
     */
    if ($counterpartyId) {
        try {
            $result = $ms->query()
                ->entity()
                ->method('counterparty')
                ->byId($counterpartyId)
                ->get();

            $counterparty = $result;
        } catch (\Exception $e) {
            //
        }
    }

    if (!$counterparty) {
        try {
            $result = $ms->query()
                ->entity()
                ->method('counterparty')
                ->send('POST', [
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone_number,
                    'tags' => [($user->type) ? UserType::Business->value : UserType::Private->value]
                ]);

            $counterparty = $result;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Получение юр лица
     */
    try {
        $result = $ms->query()
            ->entity()
            ->method('organization')
            ->byId($organizationId)
            ->get();

        $organization = $result;
    } catch (\Exception $e) {
        //
    }


    /**
     * Создание заказа
     */
    try {
        $body = new stdClass();
        $body->organization = $organization;
        $body->agent = $counterparty;

        $result = $ms->query()
            ->entity()
            ->customerorder()
            ->create($body);
    } catch (\Exception $e) {
        return $e->getMessage();
    }

    return $result;
});

/*
Auth::routes();

Route::get('/catalog/{category}/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');*/

Route::get('/clear', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:cache');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    return "Сброс кэша выполнен!";
});
