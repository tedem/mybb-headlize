# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [3.0.2] - 2026-12-25

### Fixed

- The English texts in the Admin CP now follow one writing style, with a comma before the last item of a list and common contractions. How titles are converted is the same as in 3.0.1.

## [3.0.1] - 2026-12-14

### Fixed

- Words marked with double underscores kept their underscores and were capitalized when punctuation stood next to them, as in `__headlize__,` or `(__word__)`.

## [3.0.0] - 2026-12-11

### Added

- Adds settings in ACP -> Configuration -> Settings -> Headlize: switch the plugin on and off, include reply subjects, edit the small words and exceptions, and choose Turkish casing.
- Turkish casing: `i` becomes `İ` and `I` becomes `ı`, automatically when the board's default language is Turkish.
- The first word after a colon, a dash or the end of a sentence is capitalized, and both parts of hyphenated words are capitalized (`Self-Report`).
- Words with capitals inside them (`iPhone`, `NASA`), links, e-mail addresses and domains are kept as written; a title written all in capitals is still converted.
- Punctuation around a word (quotes, brackets, commas) no longer stops it from being converted or matched as an exception.
- Adds English and Turkish language files.
- Adds installation guides in `docs/`.

### Changed

- The plugin was rebuilt in the structure of Relator for MyBB: the files are in `upload/`, and the code is split into classes under `inc/plugins/headlize/src` with an autoloader, hooks in `config/hooks.php` and settings in `config/settings.php`.
- Subjects are converted while the post is validated (`datahandler_post_validate_thread`, `datahandler_post_validate_post`) instead of after MyBB prepared them for the database.
- A server that cannot run the plugin (old PHP, no `mbstring` extension, missing files) no longer stops the forum: titles are saved as written and the Admin CP says why.
- Spaces in a row are collapsed into one.
- The "Close donation" link is handled on the plugins page instead of while building the plugin's description.
- **Upgrading:** upload the contents of `upload/` over the old files, then deactivate and activate the plugin once to add the settings.

### Fixed

- Titles with a quote or a backslash were escaped twice, so `it's` was saved as `it\'s`.
- Words starting with a non-ASCII letter (`çok`, `öğrenme`) were not capitalized.

## [2.0.1] - 2025-12-16

### Changed

- Optimized the PHP version check for improved clarity and performance.

## [2.0.0] - 2025-12-15

### Added

- Added MyBB 1.9 compatibility.

### Changed

- Increased the minimum required PHP version from 7.4 to 8.2.

## [1.1.0] - 2025-12-14

### Added

- Prevented execution on PHP versions below 7.4.
- Preserved title case exceptions during word conversion.
- Added a translation helper function.

### Changed

- Updated `$smallWords` for APA 7 and TDK compliance.
- Streamlined plugin description handling.

### Fixed

- Added a hook to convert titles when inserting posts.
- Escaped title output to prevent SQL injection.
- Extended trailing dot removal to support multiple dots.
- Removed `str_ends_with()` for PHP 7.4 compatibility.
- Removed reply prefix handling from title conversion.

## [1.0.1] - 2025-02-14

### Changed

- Updated Turkish small words.

## [1.0.0] - 2025-02-12

First release!
