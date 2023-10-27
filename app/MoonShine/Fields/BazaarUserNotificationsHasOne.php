<?php
declare(strict_types=1);

namespace App\MoonShine\Fields;

use App\Models\UserNotificationText;
use Illuminate\Database\Eloquent\Model;
use MoonShine\Fields\HasOne;

class BazaarUserNotificationsHasOne extends HasOne
{
    protected static string $view = 'moonshine::fields.has-one';


    public function beforeSave(Model $item): void
    {
        $newTextData = [];

        foreach ($this->requestValue()[0] as $key => $value) {
            if ($value !== null)
                $newTextData[$key] = $value;
        }
        $newTextData['is_pattern'] = false;

        $userNotificationText = UserNotificationText::create($newTextData);

        $item->text()->associate($userNotificationText);
    }


    public function save(Model $item): Model
    {
        return $item;
    }
}
