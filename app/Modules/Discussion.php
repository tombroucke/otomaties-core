<?php

namespace Otomaties\Core\Modules;

class Discussion
{
    /**
     * Add actions and filters
     */
    public function init(): void
    {
        add_filter('comments_open', fn() => apply_filters('otomaties_open_comments', false), 50);
    }
}
