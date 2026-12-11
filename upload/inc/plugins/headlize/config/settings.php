<?php

declare(strict_types=1);

// Read only while installing or activating the plugin (see SettingsInstaller::sync()).

global $lang;

$lang->load(TEDEM_HEADLIZE_ID);

return [
    'title' => $lang->headlize_group_title,
    'description' => $lang->headlize_group_description,
    'list' => [
        'status' => [
            'title' => $lang->headlize_setting_status_title,
            'description' => $lang->headlize_setting_status_description,
            'optionscode' => 'yesno',
            'value' => 1,
        ],
        'replies' => [
            'title' => $lang->headlize_setting_replies_title,
            'description' => $lang->headlize_setting_replies_description,
            'optionscode' => 'yesno',
            'value' => 1,
        ],
        'small_words' => [
            'title' => $lang->headlize_setting_small_words_title,
            'description' => $lang->headlize_setting_small_words_description,
            'optionscode' => 'textarea',
            'value' => tedem\Headlize\Support\Config::DEFAULTS['small_words'],
        ],
        'exceptions' => [
            'title' => $lang->headlize_setting_exceptions_title,
            'description' => $lang->headlize_setting_exceptions_description,
            'optionscode' => 'textarea',
            'value' => tedem\Headlize\Support\Config::DEFAULTS['exceptions'],
        ],
        'turkish' => [
            'title' => $lang->headlize_setting_turkish_title,
            'description' => $lang->headlize_setting_turkish_description,
            'optionscode' => "select\nauto=" . $lang->headlize_setting_turkish_auto
                . "\n1=" . $lang->headlize_setting_turkish_on
                . "\n0=" . $lang->headlize_setting_turkish_off,
            'value' => 'auto',
        ],
    ],
];
