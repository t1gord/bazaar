<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ImagesController extends Controller
{
    public static function add(Model $item, $newImages, $folder, $relation): void
    {
        if(!is_array($newImages)) {
            $newImages = [$newImages];
        }

        foreach ($newImages as $file) {
            $content = $file->getContent();
            $extension = $file->guessExtension();
            $fileName = Str::random(rand(5, 10)) . '.' . $extension;

            while(Storage::disk('public')->exists($folder . $fileName)){
                $fileName = Str::random(rand(5, 10)) . $extension;
            }

            $saveFile = Storage::disk('public')->put($folder . $fileName, $content);

            if ($saveFile) {
                $newImage = Media::create([
                    'file_name' => $fileName,
                    'path' => $folder
                ]);

                // добавить запись в pivot таблицу
                $item->$relation()->attach($newImage->id);
            }
        }
    }

    public static function delete(Model $item, $toDelete, $oldImages, $relation): void
    {
        // удалить файл
        $filesPaths = [];
        foreach ($toDelete as $id) {
            $filesPaths[] = $oldImages[$id];
        }
        
        Storage::disk('public')->delete($filesPaths);

        // удалить записи в pivot таблице
        $item->$relation()->detach($toDelete);

        // удалить записи в таблице 'media_media'
        Media::destroy($toDelete);
    }
}
