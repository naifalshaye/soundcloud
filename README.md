## Nova SoundCloud Field

A Laravel Nova field to play a SoundCloud audio

## Requirements
- PHP 8.2 or higher
- Laravel 12 or 13
- Laravel Nova 5

Nova 3 is only supported by the `1.x` release.

## Installation

You can install the package in to a Laravel app that uses Nova via composer:

```bash
composer require naif/soundcloud
```

## Usage:
Add the below to Nova/User.php resource:

```php
use Naif\Soundcloud\Soundcloud;

Soundcloud::make('Track'),
```
Copy and paste user/track_title from the SoundCloud url, or paste the whole url.

Example:

URL: https://soundcloud.com/louie-zong/hello-world

User/Title: louie-zong/hello-world

### Accepted values

The value is checked when the record is saved, and stored as entered. These are accepted:

- `user/track_title`, e.g. `louie-zong/hello-world`
- a longer path from a SoundCloud url, e.g. a playlist: `louie-zong/sets/playlist_title`
- the SoundCloud url as the share button or the browser gives it, e.g. `https://soundcloud.com/louie-zong/hello-world?si=...`:
  `http://` or `https://`, `soundcloud.com`, `www.soundcloud.com` or `m.soundcloud.com`, with or without a `?...` or `#...` part.
  The player always gets the plain `https://soundcloud.com/user/track_title` url.

`on.soundcloud.com` short links (shared from the SoundCloud app) are not accepted, because they need a lookup at SoundCloud
to find the track. Open the short link in a browser and copy the full address instead. Anything else gets a validation error.

The field can be left empty. To make it required, add the rule. The format check stays on when you add your own rules:

```php
Soundcloud::make('Track')->rules('required'),
```

To translate the error message, use `The :attribute field must be a SoundCloud track like user/track_title or https://soundcloud.com/user/track_title.`
as the key in your `lang/<locale>.json`.

The player is the official SoundCloud widget (`https://w.soundcloud.com/player/`). If your app sends a
Content-Security-Policy header, allow it with `frame-src https://w.soundcloud.com`.

<img src="https://raw.githubusercontent.com/naifalshaye/soundcloud/master/screenshots/add.png" width="700">

<img src="https://raw.githubusercontent.com/naifalshaye/soundcloud/master/screenshots/view.png" width="800">

## Upgrading from 1.x

- 2.0 requires PHP 8.2 or higher, Laravel 12 or 13 and Nova 5. Stay on `1.x` for Nova 3.
- Values are now checked when a record is saved (see [Accepted values](#accepted-values)). Stored values are not
  changed, but a record whose SoundCloud value doesn't match can't be saved until the value is fixed or cleared.

## Building the assets

```bash
composer install            # installs laravel/nova-devtool (requires your Nova credentials)
npm install
npm run prod
```

## Support:
naif@naif.io

https://www.linkedin.com/in/naif

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
