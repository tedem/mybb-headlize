# Headlize for MyBB

![Headlize. Saves the thread titles of your MyBB forum in title case. A white capital T beside a faded lowercase t on an indigo disc, with the label "title → Title".](.github/assets/social-preview.png)

Headlize converts thread and post subjects to [APA-style title case](https://apastyle.apa.org/style-grammar-guidelines/capitalization/title-case) before they are saved, so every title on your forum looks the same.

## Details

- **Version:** 3.0.1
- **MyBB version:** 1.8 and 1.9
- **PHP version:** 8.2 or newer, with the `mbstring` extension
- **Languages:** English and Turkish

## Features

- Converts new threads, replies, edits, and quick edits before MyBB saves them.
- Small words, such as `a`, `and`, `the`, `ve`, and `için`, stay lowercase, except as the first or last word or after a colon.
- Exceptions keep the form they are written in, such as `MyBB`, `jQuery`, `PHP`, and `Node.js`.
- Words with capitals inside them (`iPhone`, `NASA`), links, email addresses, and domains are kept as written. A title written all in capitals is converted.
- Words between two underscores (`__word__`) are kept as written, without the underscores.
- Both parts of hyphenated words are capitalized (`Self-Report`), and dots at the end of a title are removed.
- Supports Turkish casing (`i` → `İ`, `I` → `ı`), and turns it on by itself when the board's language is Turkish.
- Has settings in the Admin CP, under **Configuration -> Settings -> Headlize**. There you switch it on and off, include reply subjects, edit the small words and exceptions, and choose Turkish casing.

## Example

```text
this title was created as a test for the mybb __headlize__ plugin
```

is saved as

```text
This Title Was Created as a Test for the MyBB headlize Plugin
```

## Compatibility

| Plugin version  | Supported MyBB versions | PHP version required |
|-----------------|-------------------------|----------------------|
| 1.1.0           | 1.8.x                   | >= 7.4               |
| 2.0.0 - 2.0.1   | 1.8.x and 1.9.x         | >= 8.2               |
| 3.0.0 and later | 1.8.x and 1.9.x         | >= 8.2               |

## Installation

In short: Upload the contents of `upload/` to the forum root, then install and activate Headlize in the Admin CP, under **Configuration -> Plugins**.

The full guide, with updating and uninstalling, is in `docs/` in English (`en.txt`) and Turkish (`tr.txt`).

## Development

```bash
composer install
npm install
npm run prepare  # installs the Git hooks
```

The Git hooks, the PHP tools, commit messages, and the release steps are in [CONTRIBUTING.md](CONTRIBUTING.md).

## Versioning

I use [SemVer](https://semver.org/) for versioning.

## Authors

- **Medet Erdal** - _Initial work_ - [tedem](https://github.com/tedem)

## License

[MIT](LICENSE)
