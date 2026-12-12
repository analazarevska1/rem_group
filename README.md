# REM Group website: starter kit

Landing page, nav bar, and Macedonian and English languages, built for Laravel with plain JavaScript.
Colors: palette H (mocha and dusty blue).

## 1. Run it

You need PHP 8.2+ and Composer (MAMP's PHP is fine).

```bash
cd rem-group-kit
bash install.sh          
cd rem-group
php artisan serve        # open http://127.0.0.1:8000
```

No `npm install` is needed. The CSS and JS are plain files in `public/`.

Doing it by hand instead? Run `composer create-project laravel/laravel rem-group`, then copy everything inside
`overlay/` into `rem-group/` (it replaces `routes/web.php`).

If you use MAMP, point the document root at `rem-group/public`.
If you see "no such table: sessions", run `php artisan migrate` (or set `SESSION_DRIVER=file` in `.env`).

## 2. How it works

| What | Where |
|---|---|
| Pages are under a language prefix: `/mk`, `/en`, `/mk/services` ... | `routes/web.php` |
| Language is read from the URL and applied | `app/Http/Middleware/SetLocale.php` |
| Languages and public contact details | `config/rem.php` |
| All text, Macedonian and English | `lang/mk/site.php`, `lang/en/site.php` |
| Page frame (head, fonts, scripts) | `resources/views/layouts/app.blade.php` |
| Nav bar and footer | `resources/views/partials/` |
| Landing page sections | `resources/views/sections/home/` |
| Colors and fonts | `public/css/tokens.css` (change colors here only) |
| Styles | `public/css/` (`base`, `layout`, `home`) |
| JavaScript, one file per feature | `public/js/modules/` |

Inside any view, `route('contact')` automatically keeps the visitor's current language.
The language switch in the nav keeps the visitor on the same page.

### Add or change text
Edit both `lang/mk/site.php` and `lang/en/site.php` (same key in both), then use `{{ __('site.your.key') }}` in a view.
Lists (the companies, the journey steps) are arrays in the lang files, so you can add an item in both languages
and the page updates by itself.

### Cool features included (all JavaScript, in `public/js/modules/`)
- Sticky nav that turns solid on scroll, plus an animated mobile menu (`header.js`)
- Hero headline reveal, a skyline that draws itself, and mouse parallax (`parallax.js` and CSS)
- Scroll reveal on every section (`reveal.js`)
- Count-up numbers (`counters.js`)
- Keyboard-friendly tabs for the five REM companies (`ecosystem.js`)
- A property journey that plays when scrolled into view, and is clickable (`journey.js`)
- An owners / property seekers switch (`paths.js`)
- An owner income estimator with live sliders (`estimator.js`)

All motion respects "reduce motion" in the visitor's system settings.

## 3. Things to confirm with the client before showing it as final

- **Stats** (5 companies, 9 services, 1 point of contact, 360°): replace with figures REM confirms (`lang/*/site.php`, key `stats`).
- **Estimator fees** (30% for short stays, €50 per month for long-term) come from REM's own infographic.
  The page labels it "illustration only", which the marketing brief requires (no unverified returns). Keep that note.
- **Contact details** in `config/rem.php` and the address in the lang files are copied from rem.mk.
- **No photos yet.** Use REM's real property photos. The marketing brief allows stock or AI images for concept mockups
  only, and they must not misrepresent real properties.
- **Credits:** both briefs ask for the Brainster Next logo and a credit line. The credit text is in the footer; add the logo.
- Fonts (Cormorant Garamond and Manrope, both with Cyrillic) load from Google Fonts, so they need an internet connection.

## 4. What's left

Open `COLLEAGUE_TASKS.md`. Every unfinished page already has a route, a nav link, and a placeholder, so nothing 404s.
