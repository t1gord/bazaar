<?php

namespace App\Actions;

use App\Models\Review;
use Reliese\Database\Eloquent\Model;

class ReviewShortcodeReplaceAction
{
    /**
     * @param Review|null $review
     * @param string|null $content
     * @return string|null
     */
    public static function handle(Review $review = null, string $content = null): ?string
    {
        if ($content === null) {
            return $content;
        }

        $shortcodes = [
            '#USER_NAME#',
            '#USER_PHONE#',
            '#USER_EMAIL#',
            '#SITE_NAME#',
            '#REVIEW_TEXT#',
            '#OFFER_TEXT#'
        ];

        foreach ($shortcodes as $shortcode) {
            if (str_contains($content, $shortcode)) {
                $replacement = '';

                switch ($shortcode) {
                    case '#USER_NAME#':
                        $replacement = $review->user_name ?? '';
                        break;

                    case '#USER_PHONE#':
                        $replacement = $review->phone ?? '';
                        break;

                    case '#USER_EMAIL#':
                        $replacement = $review->email ?? '';
                        break;

                    case '#SITE_NAME#':
                        $replacement = config('app.name', '');
                        break;

                    case '#REVIEW_TEXT#':
                        $replacement = $review->review ?? '';
                        break;

                    case '#OFFER_TEXT#':
                        $replacement = $review->offer ?? '';
                        break;

                    default:
                        break;
                }

                $content = str_replace($shortcode, $replacement, $content);
            }
        }

        return $content;
    }
}
