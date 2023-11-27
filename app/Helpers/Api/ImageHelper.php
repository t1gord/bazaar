<?php

namespace App\Helpers\Api;

use App\Models\Media;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\File;
use Storage;

/**
 * Вспомогательный класс для работы с изображениями
 */
class ImageHelper
{
    /**
     * Сохраняет файл на диске и создает запись о нем и его связи с моделью в Базе
     * @param Model $model
     * @param $file
     * @param string $folder
     * @param string|null $name
     * @param string|null $relation
     * @return true|string
     */
    public static function save(Model $model, $file, string $folder, string $name = null, string $relation = null): true|string
    {
        try {
            if ($name === null) {
                $newPath = Storage::disk(config('app.imagesDisk'))->putFile($folder, $file);
                $newFile = new File(Storage::disk(config('app.imagesDisk'))->path($newPath));
                $image = Media::firstOrCreate(['file_name' => $newFile->getFilename(), 'path' => 'images/' . $folder . '/']);
            } else {
                Storage::disk(config('app.imagesDisk'))->putFileAs($folder, $file, $name);
                $image = Media::firstOrCreate(['file_name' => $name, 'path' => 'images/' . $folder . '/']);
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }


        if ($relation !== null) {
            $model->$relation()->sync($image->id);
        } else {
            $model->images()->sync($image->id);
        }

        return true;
    }


    /**
     * Удаляет файл с диска, удаляет запись о нем и его связи из БД
     * @param Collection $files
     * @param bool $detach
     * @param Model|null $model
     * @param string|null $relation
     * @return void
     */
    public static function delete(Collection $files, bool $detach = false, Model $model = null, string $relation = null): void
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


        Storage::disk(config('app.imagesDisk'))->delete($filesPaths);

        Media::destroy($fileIds);
    }

}
