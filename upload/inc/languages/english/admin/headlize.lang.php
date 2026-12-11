<?php

declare(strict_types=1);

// Plugin
$l['headlize_title'] = 'Headlize';
$l['headlize_description'] = 'Converts thread and post subjects to <a href="https://apastyle.apa.org/style-grammar-guidelines/capitalization/title-case" target="_blank" rel="noopener">APA-style title case</a> before they are saved.';

// Messages
$l['headlize_php_version_invalid'] = 'Headlize needs PHP {2} or newer; this server runs PHP {1}. Titles are saved as written until PHP is updated.';
$l['headlize_mbstring_missing'] = 'Headlize needs the PHP <code>mbstring</code> extension, which is not enabled on this server.';
$l['headlize_directory_not_found'] = '{1} plugin files directory (<code>{2}</code>) was not found. Upload every file in the "upload" folder.';

// Donation
$l['headlize_donation'] = '<b>Donation:</b> Support new plugins and themes via {1} or {2}';
$l['headlize_donation_close'] = 'Close donation';
$l['headlize_donation_closed'] = 'The donation message has been closed.';

// Settings
$l['headlize_group_title'] = 'Headlize';
$l['headlize_group_description'] = 'How thread and post subjects are converted to title case.';

$l['headlize_setting_status_title'] = 'Enabled';
$l['headlize_setting_status_description'] = 'Convert subjects to title case when a thread or post is saved.';

$l['headlize_setting_replies_title'] = 'Reply subjects';
$l['headlize_setting_replies_description'] = 'Convert the subjects of replies too. Thread titles are always converted.';

$l['headlize_setting_small_words_title'] = 'Small words';
$l['headlize_setting_small_words_description'] = 'Separated by spaces or new lines. These words stay lower case, unless they are the first or last word of the title or follow a colon.';

$l['headlize_setting_exceptions_title'] = 'Exceptions';
$l['headlize_setting_exceptions_description'] = 'Separated by spaces or new lines. These words keep the form they are written in here, such as <code>MyBB</code>, <code>jQuery</code> or <code>PHP</code>.';

$l['headlize_setting_turkish_title'] = 'Turkish casing';
$l['headlize_setting_turkish_description'] = 'Capitalize <code>i</code> as <code>İ</code> and lower <code>I</code> as <code>ı</code>. "Automatic" uses it when the board\'s default language is Turkish.';
$l['headlize_setting_turkish_auto'] = 'Automatic';
$l['headlize_setting_turkish_on'] = 'On';
$l['headlize_setting_turkish_off'] = 'Off';
