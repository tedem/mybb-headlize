<?php

declare(strict_types=1);

namespace tedem\Headlize\Support;

use function is_scalar;

use const PREG_SPLIT_NO_EMPTY;

/**
 * The plugin's settings from the Admin CP ("replies" reads headlize_replies).
 */
final class Config
{
    /**
     * The values used until the settings exist, for boards that uploaded the
     * new files but have not activated the plugin again yet. Also the values
     * the settings are created with.
     */
    public const DEFAULTS = [
        'status' => '1',
        'replies' => '1',
        // English: APA 7th edition, section 6.17. Turkish: TDK conjunctions and postpositions.
        'small_words' => "a an and as at but by for if in nor of on or per so the to up via yet\n"
            . 'ama ancak da de diye gibi göre için ile ise kadar ki mi mı mu mü önce sonra üzere ve veya ya',
        'exceptions' => "RE: API ASCII CPU CSS DNS FTP GPU GUI HTTP HTTPS ID IDE IP LAN OS RAM ROM SDK SQL SSH TCP UDP UI URL USB UX VPN WiFi XML\n"
            . "C C++ C# CSS3 HTML HTML5 JavaScript JSON PHP\n"
            . "AJAX ASP.NET Django jQuery Node.js React Vue.js\n"
            . 'GitHub MyBB MySQL OpenSSL PostgreSQL WordPress',
        'turkish' => 'auto',
    ];

    public static function get(string $key): string
    {
        global $mybb;

        $value = $mybb->settings[TEDEM_HEADLIZE_ID . '_' . $key] ?? self::DEFAULTS[$key] ?? '';

        return is_scalar($value) ? (string) $value : '';
    }

    /**
     * Whether a yes/no setting is switched on.
     */
    public static function enabled(string $key): bool
    {
        $value = trim(self::get($key));

        return $value !== '' && $value !== '0';
    }

    /**
     * A setting split into words (by spaces, new lines or commas), as written and without duplicates.
     *
     * @return list<string>
     */
    public static function words(string $key): array
    {
        $words = preg_split('/[\s,]+/u', self::get($key), -1, PREG_SPLIT_NO_EMPTY);

        return array_values(array_unique($words === false ? [] : $words));
    }

    /**
     * Whether titles follow Turkish casing (i ↔ İ, ı ↔ I). "auto" follows the board's default language.
     */
    public static function turkish(): bool
    {
        global $mybb;

        $value = trim(self::get('turkish'));

        if ($value === 'auto') {
            return ($mybb->settings['bblanguage'] ?? '') === 'turkish';
        }

        return $value !== '' && $value !== '0';
    }
}
