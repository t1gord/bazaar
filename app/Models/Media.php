<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Class Media
 *
 * @property int $id
 * @property string $file_name
 * @property string $path
 * @property ProductsMedia $product
 * @property Product $products
 * @property CategoriesMedia $category
 * @package App\Models
 * @property-read string $image_path
 * @property-read int|null $products_count
 * @method static \Illuminate\Database\Eloquent\Builder|Media newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Media newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Media query()
 * @method static \Illuminate\Database\Eloquent\Builder|Media whereFileName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Media whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Media wherePath($value)
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $user
 * @property-read int|null $user_count
 * @mixin \Eloquent
 */

class Media extends Model
{
    use HasFactory;

    /**
     * Таблица БД, ассоциированная с моделью.
     *
     * @var string
     */
    protected $table = 'media_media';

    protected $fillable = [
        'file_name',
        'path'
    ];

    public $timestamps = false;

    protected $hidden = ['pivot'];

    protected $appends = ['image_path'];


    /**
     * Получить id продукта, которому принадлежит медиа-файл
     */
    public function product(): HasOne
    {
        return $this->hasOne(ProductsMedia::class);
    }


    /**
     * @return BelongsToMany
     */
    public function products(): belongsToMany
    {
        return $this->belongsToMany(Product::class, 'products_media', 'media_id', 'product_id');
    }


    /**
     * Получить id категории, которому принадлежит медиа-файл
     */
    public function category(): HasOne
    {
        return $this->hasOne(CategoriesMedia::class);
    }


    /**
     * @return BelongsToMany
     */
    public function user(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_media', 'media_id', 'user_id');
    }


    /**
     * Get full path of image
     * @return string|null
     */
    public function getImagePathAttribute(): ?string
    {
        if ($this->path && $this->file_name) {
            return \Storage::url($this->path . $this->file_name);
        }

        return null;
    }


    /**
     * @return bool|null
     */
    public function delete(): ?bool
    {
        $this->product()->delete();

        return parent::delete();
    }
}
