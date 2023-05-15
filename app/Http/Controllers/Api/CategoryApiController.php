<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\CategoriesMedia;
use App\Models\Category;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use \Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $categories = Category::with('children')->with('images')->where('parent_id', null)->get();

        return CategoryResource::collection($categories);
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
        return Category::where('id', $id)->with('images')->get();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        //
    }

    /**
     * Показать дочерние категории
     */
    public function children($id): AnonymousResourceCollection
    {
        $children = Category::with('children')->with('images')->where('parent_id', $id)->get();

        return CategoryResource::collection($children);
    }

    /**
     * Получить коллекцию картинок категории
     */
    public function getImagesList(Category $category): Collection
    {
        $images = [];

        foreach ($category->media as $media) {
            $img = Media::find($media->media_id);
            $images[$media->media_id] = $img->path . $img->file_name;
        }

        return collect($images);
    }


    /**
     * Удаление картинок категории
     */
    public function deleteImages(Category $category, $imagesToDelete, $oldImages): void
    {
        // удалить запись из таблицы 'categories_media'
        CategoriesMedia::whereIn('media_id', $imagesToDelete)->where('category_id', $category->id)->delete();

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
    public function addImages(Category $category, $images): void
    {
        $folder = '/images/catalog/';

        foreach ($images as $file) {
            $content = $file->getContent();
            $extension = $file->guessExtension();
            $fileName = Str::random(rand(5, 10)) . '.' . $extension;

            while (Storage::disk('public')->exists($folder . $fileName)) {
                $fileName = Str::random(rand(5, 10)) . $extension;
            }

            $saveFile = Storage::disk('public')
                ->put($folder . $fileName, $content);

            if ($saveFile) {
                $media = Media::create([
                    'file_name' => $fileName,
                    'path' => $folder
                ]);

                CategoriesMedia::create([
                    'media_id' => $media->id,
                    'category_id' => $category->id
                ]);
            }
        }
    }
}
