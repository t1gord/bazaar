<?php

namespace App\MoonShine\Fields;

use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\ProductApiController;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use MoonShine\Fields\File;
use MoonShine\Traits\Fields\FileTrait;

final class BazaarImage extends File
{
    use FileTrait;

    protected static string $view = 'admin.fields.bazaar_image';

    public function indexViewValue(Model $item, bool $container = true): string
    {
        if (!$item->{$this->field()} or !$item->{$this->field()}->first()) {
            return '';
        }

        if ($this->isMultiple()) {
            $images = new Collection();

            foreach ($item->{$this->field()} as $image) {
                $images->put($image->id, $image->path . $image->file_name);
            }
            return view('moonshine::ui.image', [
                'values' => $images
                    ->map(fn($value) => $this->pathWithDir($value ?? ''))
                    ->toArray(),
            ])->render();
        }

        $image = $item->{$this->field()}->first();

        return view('moonshine::ui.image', [
            'value' => $this->pathWithDir($image->path . $image->file_name),
        ])->render();
    }


    public function formViewValue(Model $item): Collection|string
    {
        $images = new Collection();

        foreach ($item->{$this->field()} as $image) {
            $images->put($image->id, $image->path . $image->file_name);
        }

        return $images;
    }


    public function save(Model $item): Model
    {
        $controller = match (true) {
            $item instanceof Product => new ProductApiController,
            $item instanceof Category => new CategoryApiController,
        };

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
            $controller->deleteImages($item, $toDelete, $oldMedia);
        }

        /**
         * Добавление новых картинок
         */
        if (request()->files->get('images')) {
            $controller->addImages($item, request()->files->get('images'));
        }

        return $item;
    }
}
