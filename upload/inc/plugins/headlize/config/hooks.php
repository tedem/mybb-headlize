<?php

declare(strict_types=1);

use tedem\Headlize\Hook\Admin\Donation;
use tedem\Headlize\Hook\DataHandler\Subjects;

// MyBB's add_hook() keys hooks by their callback, so it needs the [Class::class, 'method'] form.

if (\defined('IN_ADMINCP')) {
    // Configuration -> Plugins: the "Close donation" link.
    $plugins->add_hook('admin_config_plugins_begin', [Donation::class, 'dismiss']);
}

// Subjects are converted once validated and before the post handler escapes
// them: new threads, replies, edits, quick edits, and drafts.
$plugins->add_hook('datahandler_post_validate_thread', [Subjects::class, 'thread']);
$plugins->add_hook('datahandler_post_validate_post', [Subjects::class, 'post']);
