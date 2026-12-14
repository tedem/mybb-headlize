<?php

declare(strict_types=1);

namespace tedem\Headlize\Support;

use function count;
use function implode;

use const PREG_SPLIT_NO_EMPTY;

/**
 * Converts a title to APA-style title case.
 *
 * - The first and last words, and the first word after a colon, a dash or the
 *   end of a sentence, are always capitalized.
 * - Small words (articles, short conjunctions and prepositions) stay lower case.
 * - Both parts of a hyphenated word are capitalized ("Self-Report").
 * - Exceptions keep the form they are written in ("MyBB", "jQuery").
 * - Words with capitals inside them ("iPhone", "NASA") are kept as written,
 *   unless the whole title is written in capitals.
 * - Words between double underscores ("__word__") are kept as written,
 *   without the underscores.
 * - Links, e-mail addresses and domains are kept as written.
 * - Dots at the end of the title are removed.
 */
final readonly class TitleCase
{
    /** @var array<string, true> */
    private array $smallWords;

    /** @var array<string, string> the exceptions, keyed by their folded form */
    private array $exceptions;

    /**
     * @param list<string> $smallWords words that stay lower case inside a title
     * @param list<string> $exceptions words that keep the form they are written in
     * @param bool         $turkish    whether "i" and "ı" follow Turkish casing (i ↔ İ, ı ↔ I)
     */
    public function __construct(array $smallWords, array $exceptions, private bool $turkish = false)
    {
        $small = [];

        foreach ($smallWords as $word) {
            $small[$this->fold($word)] = true;
        }

        $known = [];

        foreach ($exceptions as $word) {
            $known[$this->fold($word)] = $word;
        }

        $this->smallWords = $small;
        $this->exceptions = $known;
    }

    public function convert(string $title): string
    {
        $words = preg_split('/\s+/u', trim($title), -1, PREG_SPLIT_NO_EMPTY);

        // Invalid UTF-8, or nothing but spaces: leave the title as it is.
        if ($words === false || $words === []) {
            return $title;
        }

        $shouting = $this->isShouting($words);
        $last = count($words) - 1;
        $startsPhrase = true;

        foreach ($words as $index => $word) {
            $words[$index] = $this->word($word, $startsPhrase || $index === $last, $shouting);
            $startsPhrase = preg_match('/[:.!?\x{2013}\x{2014}]$/u', $word) === 1 || $word === '-';
        }

        $converted = rtrim(implode(' ', $words), '.');

        return $converted === '' ? $title : $converted;
    }

    /**
     * @param bool $capitalize whether a small word must be capitalized too
     */
    private function word(string $word, bool $capitalize, bool $shouting): string
    {
        $marked = $this->unmark($word);

        if ($marked !== null) {
            return $marked;
        }

        $exception = $this->exceptions[$this->fold($word)] ?? null;

        if ($exception !== null) {
            return $exception;
        }

        // Leading and trailing punctuation: quotes, brackets, commas, colons.
        if (preg_match('/^([^\p{L}\p{N}]*)(.*?)([^\p{L}\p{N}+#]*)$/us', $word, $match) !== 1 || $match[2] === '') {
            return $word;
        }

        [, $before, $core, $after] = $match;

        $exception = $this->exceptions[$this->fold($core)] ?? null;

        if ($exception !== null) {
            return $before . $exception . $after;
        }

        // Links, e-mail addresses and domains ("example.com").
        if (preg_match('~://|@|\.\p{L}~u', $core) === 1) {
            return $word;
        }

        $parts = explode('-', $core);

        foreach ($parts as $index => $part) {
            $parts[$index] = $this->part($part, $capitalize && $index === 0, $shouting);
        }

        return $before . implode('-', $parts) . $after;
    }

    private function part(string $part, bool $capitalize, bool $shouting): string
    {
        if ($part === '') {
            return $part;
        }

        $exception = $this->exceptions[$this->fold($part)] ?? null;

        if ($exception !== null) {
            return $exception;
        }

        // Capitals after the first letter: an acronym or a name such as "iPhone".
        if (! $shouting && preg_match('/\p{Lu}/u', mb_substr($part, 1)) === 1) {
            return $part;
        }

        $lower = $this->lower($part);

        if (! $capitalize && isset($this->smallWords[$this->fold($part)])) {
            return $lower;
        }

        return $this->upper(mb_substr($lower, 0, 1)) . mb_substr($lower, 1);
    }

    private function lower(string $text): string
    {
        if ($this->turkish) {
            $text = strtr($text, ['I' => 'ı', 'İ' => 'i']);
        }

        return mb_strtolower($text);
    }

    private function upper(string $text): string
    {
        if ($this->turkish) {
            $text = strtr($text, ['i' => 'İ', 'ı' => 'I']);
        }

        return mb_strtoupper($text);
    }

    /**
     * The word without its "__" markers, or null when it is not marked. Punctuation
     * around the markers stays: "(__word__)," becomes "(word),".
     */
    private function unmark(string $word): ?string
    {
        if (preg_match('/^([^\p{L}\p{N}_]*)__(.+?)__([^\p{L}\p{N}_]*)$/us', $word, $match) !== 1) {
            return null;
        }

        return $match[1] . $match[2] . $match[3];
    }

    /**
     * A form for comparing words, the same for every casing of them ("İçin", "için", "IÇIN").
     */
    private function fold(string $word): string
    {
        return mb_strtolower(strtr($word, ['İ' => 'i', 'I' => 'i', 'ı' => 'i']));
    }

    /**
     * Whether the title is written in capitals: no lower-case letters, and more than one word.
     *
     * @param list<string> $words
     */
    private function isShouting(array $words): bool
    {
        $title = implode(' ', $words);

        return count($words) > 1
            && preg_match('/\p{Lu}/u', $title) === 1
            && preg_match('/\p{Ll}/u', $title) === 0;
    }
}
