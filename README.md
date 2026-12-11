# Headlize for MyBB

![Headlize for MyBB: thread titles are saved in APA-style title case](.github/assets/banner.jpg)

Headlize converts thread and post subjects to [APA-style title case](https://apastyle.apa.org/style-grammar-guidelines/capitalization/title-case) before they are saved, so every title on your forum looks the same.

## Details

- **Version:** 3.0.0
- **MyBB Version:** 1.8 and 1.9
- **PHP Version:** 8.2 or newer, with the `mbstring` extension
- **Languages:** English and Turkish.

## Features

- Converts new threads, replies, edits and quick edits, before MyBB saves them.
- Small words (`a`, `and`, `the`, `ve`, `için` …) stay lower case, except as the first or last word or after a colon.
- Exceptions keep the form they are written in: `MyBB`, `jQuery`, `PHP`, `Node.js` …
- Words with capitals inside them (`iPhone`, `NASA`), links, e-mail addresses and domains are kept as written. A title written all in capitals is converted.
- Words between two underscores (`__word__`) are kept as written, without the underscores.
- Both parts of hyphenated words are capitalized (`Self-Report`), and dots at the end of a title are removed.
- Turkish casing (`i` → `İ`, `I` → `ı`), automatic when the board's language is Turkish.
- Settings in ACP -> Configuration -> Settings -> Headlize: switch it on and off, include reply subjects, edit the small words and exceptions, choose Turkish casing.

## Example

```text
this title was created as a test for the mybb __headlize__ plugin
```

is saved as

```text
This Title Was Created as a Test for the MyBB headlize Plugin
```

## Compatibility

| Plugin Version  | Supported MyBB Versions | PHP Version Required |
|-----------------|-------------------------|----------------------|
| 1.1.0           | 1.8.x                   | >= 7.4               |
| 2.0.0 - 2.0.1   | 1.8.x and 1.9.x         | >= 8.2               |
| 3.0.0 and later | 1.8.x and 1.9.x         | >= 8.2               |

## Installation

In short: upload the contents of `upload/` to the forum root, then install and activate Headlize in ACP -> Configuration -> Plugins.

The full guide, with updating and uninstalling, is in `docs/` in English (`en.txt`) and Turkish (`tr.txt`).

## Development

```bash
composer install
composer check   # rector and php-cs-fixer, dry run
composer lint    # fix the code style
```

The plugin's code lives in `upload/inc/plugins/headlize/`:

```
headlize.php                  entry point: plugin info, requirements, install hooks
headlize/bootstrap.php        autoloader for the tedem\Headlize namespace
headlize/config/hooks.php     the MyBB hooks the plugin listens to
headlize/config/settings.php  the settings, read while installing or activating
headlize/src/                 classes (Hook, Installer, Support)
```

## Versioning

I use [SemVer](https://semver.org/) for versioning.

## Authors

- **Medet Erdal** - _Initial work_ - [tedem](https://github.com/tedem)

## License

[MIT](LICENSE)
