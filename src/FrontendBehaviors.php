<?php

/**
 * @brief lazyLoading, a plugin for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Plugins
 *
 * @author Franck Paul and contributors
 *
 * @copyright Franck Paul contact@open-time.net
 * @copyright GPL-2.0 https://www.gnu.org/licenses/gpl-2.0.html
 */

declare(strict_types=1);

namespace Dotclear\Plugin\lazyLoading;

class FrontendBehaviors
{
    /**
     * @param string                        $tag    The tag
     * @param array<int|string, mixed>      $args   The arguments containing required filter(s) to apply
     */
    public static function publicAfterContentFilter(string $tag, array $args): string
    {
        if (!My::settings()->getBool('enabled', false)) {
            return '';
        }

        // If only on Entry/Comment content uncomment next line
        if (!in_array($tag, ['EntryContent', 'EntryExcerpt', 'CommentContent'], true)) {
            return '';
        }

        $content = is_string($content = $args[0]) ? $content : '';
        if ($content === '') {
            return '';
        }

        // Look for img or iframe in content ($args[0])
        // Code adapted from WP Lazy Loading plugin (see https://github.com/WordPress/wp-lazy-loading)
        // @phpstan-ignore assign.unused ($args[0] is a reference to a string)
        $args[0] = preg_replace_callback('/<(img|iframe)\s[^>]+/', static function (array $matches): string {
            // Look if a loading attribute is already here or not
            if (!(bool) preg_match('/\sloading\s*=/', $matches[0])) {
                $buffer = ' loading="lazy"';
                // Look if no alt attribute is present or if it is empty
                // Look if a decoding attribute is already here or not
                if (!(bool) preg_match('/\salt="([^"]+?)"\s*/', $matches[0]) && !(bool) preg_match('/\sdecoding\s*=/', $matches[0])) {
                    // Decoding attribute not found, add one
                    $buffer .= ' decoding="async"';
                }

                // Loading attribute not found, add one
                return str_replace('<' . $matches[1], '<' . $matches[1] . $buffer, $matches[0]);
            }

            // loading attribute already set, return all
            return $matches[0];
        }, $content);

        return '';
    }
}
