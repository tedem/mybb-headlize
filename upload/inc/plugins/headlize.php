<?php

declare(strict_types=1);

/**
 * Headlize for MyBB.
 *
 * Converts thread and post subjects to APA-style title case before they are
 * saved.
 *
 * This file must stay parseable on old PHP versions, so that an unsupported
 * server shows a message in the Admin CP instead of a parse error: keep the
 * PHP 8 syntax in the classes it loads.
 *
 * @author Medet "tedem" Erdal
 * @license MIT, see LICENSE
 *
 * @see https://github.com/tedem/mybb-headlize
 */

if (! \defined('IN_MYBB')) {
    exit('(-_*) This file cannot be accessed directly.');
}

\define('TEDEM_HEADLIZE_AUTHOR', 'tedem');
\define('TEDEM_HEADLIZE_ID', 'headlize');
\define('TEDEM_HEADLIZE_NAME', 'Headlize');
\define('TEDEM_HEADLIZE_VERSION', '3.0.0');
\define('TEDEM_HEADLIZE_SEP', DIRECTORY_SEPARATOR);
\define('TEDEM_HEADLIZE_DIR', __DIR__ . TEDEM_HEADLIZE_SEP . TEDEM_HEADLIZE_ID);
\define('TEDEM_HEADLIZE_PHP_MIN_VERSION', '8.2');

// The plugin is only loaded when the server can run it. A failed check never
// stops the forum: titles are saved as written and the Admin CP says why.
if (headlize_requirements_error() === null) {
    require_once TEDEM_HEADLIZE_DIR . TEDEM_HEADLIZE_SEP . 'bootstrap.php';
}

/**
 * Why the plugin cannot run on this server, or null when it can.
 */
function headlize_requirements_error(): ?string
{
    static $error = false;

    if ($error !== false) {
        return $error;
    }

    $error = null;

    if (version_compare(PHP_VERSION, TEDEM_HEADLIZE_PHP_MIN_VERSION, '<')) {
        $error = headlize_lang('headlize_php_version_invalid', PHP_VERSION, TEDEM_HEADLIZE_PHP_MIN_VERSION);
    } elseif (! \function_exists('mb_convert_case')) {
        $error = headlize_lang('headlize_mbstring_missing');
    } elseif (! is_file(TEDEM_HEADLIZE_DIR . TEDEM_HEADLIZE_SEP . 'bootstrap.php')) {
        $error = headlize_lang('headlize_directory_not_found', TEDEM_HEADLIZE_NAME, htmlspecialchars_uni(TEDEM_HEADLIZE_DIR));
    }

    return $error;
}

/**
 * A phrase from the plugin's language file.
 *
 * @param mixed ...$args
 */
function headlize_lang(string $key, ...$args): string
{
    global $lang;

    if (! isset($lang->{$key})) {
        // The phrases live in the Admin CP language folder; outside it the
        // file is missing, so a failed load must not stop the page.
        $lang->load(TEDEM_HEADLIZE_ID, false, true);
    }

    if (! isset($lang->{$key})) {
        return $key;
    }

    return $args === [] ? (string) $lang->{$key} : (string) $lang->sprintf($lang->{$key}, ...$args);
}

function headlize_info(): array
{
    $description = '<div style="margin-block-start: 1em;">' . headlize_lang('headlize_description') . '</div>';

    $error = headlize_requirements_error();

    if ($error !== null) {
        $description .= '<div style="margin-block-start: 1em; color: #b91c1c; font-weight: bold;">' . $error . '</div>';
    } elseif (headlize_is_installed()) {
        $description .= tedem\Headlize\Hook\Admin\Donation::notice();
    }

    return [
        'name' => TEDEM_HEADLIZE_NAME,
        'description' => $description,
        'website' => 'https://github.com/tedem/mybb-headlize',
        'author' => TEDEM_HEADLIZE_AUTHOR,
        'authorsite' => 'https://tedem.dev',
        'version' => TEDEM_HEADLIZE_VERSION,
        'codename' => TEDEM_HEADLIZE_AUTHOR . '_' . TEDEM_HEADLIZE_ID,
        'compatibility' => '18*,19*',
    ];
}

/**
 * Stop an install or activation that cannot work, with the reason.
 */
function headlize_require_support(): void
{
    $error = headlize_requirements_error();

    if ($error === null) {
        return;
    }

    if (\function_exists('flash_message') && \function_exists('admin_redirect')) {
        flash_message($error, 'error');
        admin_redirect('index.php?module=config-plugins');
    }

    exit($error);
}

function headlize_install(): void
{
    headlize_require_support();

    tedem\Headlize\Installer\Installer::install();
}

function headlize_is_installed(): bool
{
    global $cache;

    $plugins = $cache->read(TEDEM_HEADLIZE_AUTHOR);

    return \is_array($plugins) && isset($plugins[TEDEM_HEADLIZE_ID]);
}

function headlize_uninstall(): void
{
    headlize_require_support();

    tedem\Headlize\Installer\Installer::uninstall();
}

function headlize_activate(): void
{
    headlize_require_support();

    tedem\Headlize\Installer\Installer::activate();
}

function headlize_deactivate(): void
{
}
