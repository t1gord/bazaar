<?php

namespace App\Actions;

class NewUserShortcodeReplaceAction
{
    /**
     * @param string $password
     * @param string|null $title
     * @param string|null $text
     * @return string|null
     */
    public static function handle(string $password, string $title = null, string $text = null): ?string
    {
        $content = $title ?? $text;
        if ($content === null) {
            return $content;
        }

        $shortcodes = [
            '#SITE_NAME#',
            '#PASSWORD#'
        ];

        foreach ($shortcodes as $shortcode) {
            if (str_contains($content, $shortcode)) {
                switch ($shortcode) {
                    case '#SITE_NAME#':
                        $replacement = config('app.name');
                        break;
                    case '#PASSWORD#':
                        $replacement = $password;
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
