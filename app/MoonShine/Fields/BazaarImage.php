<?php

namespace App\MoonShine\Fields;

use App\Models\CategoriesMedia;
use App\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use MoonShine\Fields\File;
use MoonShine\Traits\Fields\FileTrait;
use Illuminate\Support\Facades\Storage;

final class BazaarImage extends File
{
    use FileTrait;

    protected static string $view = 'admin.fields.bazaar_image';

    public function indexViewValue(Model $item, bool $container = true): string
    {
        if (!$item->{$this->field()}) {
            return '';
        }

        $images = [];

        if ($this->isMultiple()) {
            foreach (collect($item->{$this->field()}) as $media) {
                $img = Media::find($media->media_id);
                $images[] = $img->path . $img->file_name;
            }

            return view('moonshine::ui.image', [
                'values' => collect($images)
                    ->map(fn($value) => $this->path($value ?? ''))
                    ->toArray(),
            ])->render();
        }

        foreach ($item->{$this->field()} as $media) {
            $img = Media::find($media->media_id);
            $images[] = $img->path . $img->file_name;
        }

        return view('moonshine::ui.image', [
            'value' => $this->path(collect($images)),
        ])->render();
    }


    public function formViewValue(Model $item): string|Collection
    {
        $images = [];

        if ($this->isMultiple() && !$item->{$this->field()} instanceof Collection) {
            foreach (collect($item->{$this->field()}) as $media) {
                $img = Media::find($media->media_id);
                $images[] = $img->file_name;
            }
            return collect($images);
        }

        foreach ($item->{$this->field()} as $media) {
            $img = Media::find($media->media_id);
            $images[$media->media_id] = $img->path . $img->file_name;
        }

        return collect($images);
    }


    public function save(Model $item): Model
    {
        define('FOLDER_PATH', '/images/catalog/');

        /**
         * Удаление картинок
         */
        // новый список изображений
        $new_media = request(
            'hidden_id_' . $this->nameDot(),
            $this->getDefault() ?? old('hidden_id_' . $this->nameDot(), false)
        );
        if (!$new_media) {
            $new_media = [];
        }

        $old_media = $this->formViewValue($item)->all(); // старый список изображений (до редактирования)

        $to_delete = array_diff(array_keys($old_media), $new_media); // список на удаление

        if (!empty($to_delete)) {
            // удалить запись из таблицы 'categories_media'
            CategoriesMedia::whereIn('media_id', $to_delete)->where('category_id', $item->id)->delete();

            // удалиь запись из таблицы 'media_media'
            Media::whereIn('id', $to_delete)->delete();

            // удалить файл
            $file_paths = [];
            foreach ($to_delete as $id) {
                $file_paths[] = $old_media[$id];
            }
            Storage::disk('public')->delete($file_paths);
        }

        /**
         * Добавление новых картинок
         */
        if (request()->files->get('media')) {
            foreach (request()->files->get('media') as $file) {
                $content = $file->getContent();
                $extension = $file->guessExtension();
                $fileName = Str::random(rand(5, 10)) . '.' . $extension;

                while(Storage::disk('public')->exists(FOLDER_PATH . $fileName)){
                    $fileName = Str::random(rand(5, 10)) . $extension;
                }

                $saveFile = Storage::disk('public')
                    ->put(FOLDER_PATH . $fileName, $content);

                if ($saveFile) {
                    $media = Media::create([
                        'file_name' => $fileName,
                        'path' => FOLDER_PATH
                    ]);

                    CategoriesMedia::create([
                        'media_id' => $media->id,
                        'category_id' => $item->id
                    ]);
                }
            }
        }

        return $item;
    }
}
