<?php

namespace App\MoonShine\Fields;

use App\Http\Controllers\Admin\ImagesController;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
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
        $folder = match (true) {
            $item instanceof Product => 'images/product/',
            $item instanceof Category => 'images/catalog/',
            $item instanceof User => 'images/user/',
        };

        if (!$item->exists) {
            $item->save();
        }

        // новый список изображений
        $newImages = request(
            'hidden_id_' . $this->nameDot(),
            old('hidden_id_' . $this->nameDot(), false)
        );

        if (!$newImages) {
            $newImages = [];
        }

        if(!is_array($newImages))
            $newImages = [$newImages];

        $oldImages = $this->formViewValue($item)->all(); // старый список изображений (до редактирования)

        if (!empty($oldImages)) {
            $toDelete = array_diff(array_keys($oldImages), $newImages); // список на удаление

            if (!empty($toDelete)) {
                ImagesController::delete($item, $toDelete, $oldImages, $this->nameDot());
            }
        }

        if (request()->files->get($this->nameDot())) {
            ImagesController::add($item, request()->files->get($this->nameDot()), $folder, $this->nameDot());
        }

        return $item;
    }


    public function afterDelete(Model $item): void
    {
        if (! $this->isDeleteFiles()) {
            return;
        }

        if ($this->isMultiple()) {
            foreach ($item->{$this->field()} as $value) {
                $this->deleteFile($value);
            }
        } elseif (! empty($item->{$this->field()})) {
            $this->deleteFile($item->{$this->field()});
        }

        $this->deleteDir();
    }
}
