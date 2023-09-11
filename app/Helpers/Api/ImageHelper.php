<?php

namespace App\Helpers\Api;

use App\Models\Media;
use Illuminate\Http\File;
use Storage;

class ImageHelper
{
    public static function save($model, $file, $folder, $name = null, $relation = null): true|string
    {
        try {
            if (!$name) {
                $newPath = Storage::disk('public')->putFile($folder, $file);
                $newFile = new File(Storage::disk('public')->path($newPath));
                $image = Media::firstOrCreate(['file_name' => $newFile->getFilename(), 'path' => 'images/' . $folder . '/']);
            } else {
                Storage::disk('public')->putFileAs($folder, $file, $name);
                $image = Media::firstOrCreate(['file_name' => $name, 'path' => 'images/' . $folder . '/']);
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }


        if ($relation) {
            $model->$relation()->sync($image->id);
        } else {
            $model->images()->sync($image->id);
        }

        return true;
    }


    public static function delete($files, $detach = false, $model = null, $relation = null): void
    {
        $filesPaths = [];
        $fileIds = [];
        foreach ($files as $file) {
            $filesPaths[] = $file->path . $file->file_name;
            $fileIds[] = $file->id;
        }

        // удалить записи в pivot таблице
        if ($detach)
            $model->$relation()->detach($fileIds);


        Storage::disk('public')->delete($filesPaths);

        Media::destroy($fileIds);
    }

}
