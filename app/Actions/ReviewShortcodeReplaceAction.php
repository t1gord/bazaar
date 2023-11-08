<?php

namespace App\Actions;

class ReviewShortcodeReplaceAction
{
    /**
     * * Замена шорткодов на реальные данные
     * @param $review
     * @param string|null $title
     * @param string|null $text
     * @return string|null
     */
    public static function handle($review, string $title = null, string $text = null): ?string
    {

        $shortcodeReplacements = [
            '#USER_NAME#' => $review->user_name,
            '#USER_PHONE#' => $review->phone,
            '#USER_EMAIL#' => $review->email,
            '#SITE_NAME#' => config('app.name'),
            '#REVIEW_TEXT#' => $review->review,
            '#OFFER_TEXT#' => $review->offer
        ];

        $content = $title ?? $text;

        foreach ($shortcodeReplacements as $shortcode => $replacement) {
            $content = str_replace($shortcode, $replacement, $content);
        }
        return $content;

    }
}
