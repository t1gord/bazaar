<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Media;
use App\Models\Product;
use App\Models\ProductsMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = [];

        if (!$request->categories) {
            $products = Product::all();

            foreach ($products as $product) {
                $data[] = collect($product)->put('images', $this->getImagesList($product));
            }

        } else {
            foreach ($request->categories as $category_id) {
                $category = Category::find((int)$category_id);

                if ($category) {
                    $products = $category->products;

                    foreach ($products as $product) {
                        $data[] = collect($product)->put('images', $this->getImagesList($product));
                    }
                }
            }
        }

        return ProductResource::collection($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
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
    public function show(string $id)
    {
        $product = Product::find($id);

        return collect($product)->put('images', $this->getImagesList($product));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Получить коллекцию картинок товара
     */
    public function getImagesList(Product $product): Collection
    {
        $images = [];

        foreach ($product->media as $media) {
            $img = Media::find($media->media_id);
            $images[$media->media_id] = $img->path . $img->file_name;
        }

        return collect($images);
    }

    /**
     * Удаление картинок категории
     */
    public function deleteImages(Product $product, $imagesToDelete, $oldImages): void
    {
        // удалить запись из таблицы 'products_media'
        ProductsMedia::whereIn('media_id', $imagesToDelete)->where('product_id', $product->id)->delete();

        // удалиь запись из таблицы 'media_media'
        Media::whereIn('id', $imagesToDelete)->delete();

        // удалить файл
        $filesPaths = [];
        foreach ($imagesToDelete as $id) {
            $filesPaths[] = $oldImages[$id];
        }
        Storage::disk('public')->delete($filesPaths);
    }


    /**
     * Добавление картинок в категорию
     */
    public function addImages(Product $product, $images): void
    {
        $folder = '/images/product/';

        foreach ($images as $file) {
            $content = $file->getContent();
            $extension = $file->guessExtension();
            $fileName = Str::random(rand(5, 10)) . '.' . $extension;

            while(Storage::disk('public')->exists($folder . $fileName)){
                $fileName = Str::random(rand(5, 10)) . $extension;
            }

            $saveFile = Storage::disk('public')
                ->put($folder . $fileName, $content);

            if ($saveFile) {
                $media = Media::create([
                    'file_name' => $fileName,
                    'path' => $folder
                ]);

                ProductsMedia::create([
                    'media_id' => $media->id,
                    'product_id' => $product->id
                ]);
            }
        }
    }
}
