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

if (isset($this) && is_object($this) && method_exists($this, 'registerModule') && isset($this->id) && is_string($this->id)) {
    $this->registerModule(
        'lazyLoading',
        'Implements lazy loading attribute for images and iframes',
        'Franck Paul',
        '9.1.1',
        [
            'date'        => '2026-12-23T07:58:01+0100',
            'requires'    => [['core', '2.40']],
            'permissions' => 'My',
            'type'        => 'plugin',
            'settings'    => ['blog' => '#params.lazyloading_settings'],

            'details'    => 'https://open-time.net/?q=lazyLoading',
            'support'    => 'https://github.com/franck-paul/lazyLoading',
            'repository' => 'https://raw.githubusercontent.com/franck-paul/lazyLoading/main/dcstore.xml',
            'license'    => 'gpl2',
        ]
    );
}
