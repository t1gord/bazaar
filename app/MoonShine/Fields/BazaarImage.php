<?php

namespace App\MoonShine\Fields;

use App\Http\Controllers\Api\CategoryApiController;
use App\Models\CategoriesMedia;
use App\Models\Category;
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

        $CategoryApiController = new CategoryApiController;

        if ($this->isMultiple()) {
            return view('moonshine::ui.image', [
                'values' => $CategoryApiController->getImagesList($item)
                    ->map(fn($value) => $this->path($value ?? ''))
                    ->toArray(),
            ])->render();
        }

        return view('moonshine::ui.image', [
            'value' => $this->path($CategoryApiController->getImagesList($item)),
        ])->render();
    }


    public function formViewValue(Model $item): string|Collection
    {
        $CategoryApiController = new CategoryApiController;

        if ($this->isMultiple() && !$item->{$this->field()} instanceof Collection) {
            return $CategoryApiController->getImagesList($item);
        }

        return $CategoryApiController->getImagesList($item);
    }


    public function save(Model $item): Model
    {
        define('FOLDER_PATH', '/images/catalog/');

        $CategoryApiController = new CategoryApiController;

        /**
         * Удаление картинок
         */
        // новый список изображений
        $newMedia = request(
            'hidden_id_' . $this->nameDot(),
            $this->getDefault() ?? old('hidden_id_' . $this->nameDot(), false)
        );
        if (!$newMedia) {
            $newMedia = [];
        }

        $oldMedia = $this->formViewValue($item)->all(); // старый список изображений (до редактирования)

        $toDelete = array_diff(array_keys($oldMedia), $newMedia); // список на удаление

        if (!empty($toDelete)) {
            $CategoryApiController->deleteImages($item, $toDelete, $oldMedia);
        }

        /**
         * Добавление новых картинок
         */
        if (request()->files->get('media')) {
            $CategoryApiController->addImages($item, request()->files->get('media'));
        }

        return $item;
    }
}
