<?php

declare(strict_types=1);

namespace tedem\Headlize\Hook\DataHandler;

use tedem\Headlize\Support\Config;
use tedem\Headlize\Support\TitleCase;

use function is_array;
use function is_object;
use function is_string;

/**
 * Thread and post subjects in MyBB's post data handler.
 *
 * The validate hooks run before the handler escapes the subject for the
 * database, so the title is converted as plain text and escaped once, by MyBB.
 */
final class Subjects
{
    private static ?TitleCase $titleCase = null;

    /**
     * A new thread (datahandler_post_validate_thread).
     */
    public static function thread(mixed $handler): void
    {
        self::convert($handler);
    }

    /**
     * A reply or an edit (datahandler_post_validate_post). Editing a thread's
     * first post changes the thread's title, so it is always converted.
     */
    public static function post(mixed $handler): void
    {
        if (! is_object($handler)) {
            return;
        }

        if (! Config::enabled('replies') && ! ($handler->first_post ?? false)) {
            return;
        }

        self::convert($handler);
    }

    private static function convert(mixed $handler): void
    {
        if (! is_object($handler) || ! is_array($handler->data ?? null) || ! Config::enabled('status')) {
            return;
        }

        $subject = $handler->data['subject'] ?? null;

        if (! is_string($subject) || $subject === '') {
            return;
        }

        $handler->data['subject'] = self::titleCase()->convert($subject);
    }

    /**
     * One converter per request: the settings do not change while a page is built.
     */
    private static function titleCase(): TitleCase
    {
        return self::$titleCase ??= new TitleCase(
            Config::words('small_words'),
            Config::words('exceptions'),
            Config::turkish(),
        );
    }
}
