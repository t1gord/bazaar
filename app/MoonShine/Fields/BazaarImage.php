<?php

namespace App\MoonShine\Fields;

use App\Models\Media;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use MoonShine\Fields\File;

final class BazaarImage extends File
{
    protected static string $view = 'admin.fields.bazaar_image';

    public function indexViewValue(Model $item, bool $container = true): string
    {
        if (! $item->{$this->field()}) {
            return '';
        }

        if ($this->isMultiple()) {
            return view('moonshine::ui.image', [
                'values' => collect($item->{$this->field()})
                    ->map(fn ($value) => $this->path($value ?? ''))
                    ->toArray(),
            ])->render();
        }

        return view('moonshine::ui.image', [
            'value' => $this->path($item->{$this->field()}),
        ])->render();
    }

    public function formViewValue(Model $item): string|Collection
    {
        $path = '';

        if ($this->isMultiple() && ! $item->{$this->field()} instanceof Collection) {
            return collect($item->{$this->field()});
        }

        foreach ($item->{$this->field()} as $media) {
            $img = Media::find($media->media_id);
            $path = $img->file_name;
        }

//        return $item->{$this->field()} ?? '';
        return '/' . $path;
    }
}
