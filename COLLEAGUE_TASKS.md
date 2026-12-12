# Tasks for the second developer

The landing page, nav bar, and MK/EN setup are done. Your job is the inner pages.
Read `README.md` first (5 minutes) so you know where things live.

## House rules
1. **Every visible word goes in both lang files** (`lang/mk/site.php` and `lang/en/site.php`).
   Never type text straight into a view. Use `{{ __('site.services.title') }}`.
2. **Use the colors and spacing from `public/css/tokens.css`.** No new hex colors in other files.
3. **Put CSS in its own file** (for example `public/css/services.css`) and add a `<link>` for it in the page that needs it.
   Put JavaScript in `public/js/modules/` and import it in `public/js/app.js`.
4. **Reuse the pieces that exist:** `.container`, `.section`, `.section-head`, `.eyebrow`, `.btn`, the dark and cream sections.
5. **Links:** always `route('name')` so the language is kept.
6. Keep the tone: premium, calm, clear, with no promises of guaranteed profit.

## How to turn a placeholder into a real page
1. Create `resources/views/pages/services.blade.php` (copy the shape of `pages/home.blade.php`).
2. In `app/Http/Controllers/PageController.php`, change `return $this->placeholder('services');`
   to `return view('pages.services');`.
3. Start the page with a dark `.page-hero` (like the placeholder) so the transparent nav bar stays readable.

## Tasks, in order of importance

### 1. Contact / inquiry page (`contact`): most important
Every call to action on the site points here, and the marketing brief measures success by "qualified leads by service".
- Form: name, email, phone, **service type** (dropdown: buy, rent, short stay, management, furnishing, cleaning, renovation, rent a car, invest, other), message.
- Validate on the server (`FormRequest`), with error messages in both languages.
- Save to an `inquiries` table (migration and model), and show a success message in the visitor's language.
- Bonus: read `?service=...` from the URL to pre-select the dropdown (the ecosystem and path buttons can pass it).

### 2. Properties page (`properties`)
- Seed 9 to 12 demo properties (migration, model, seeder): title, type (buy / rent / short stay), city, bedrooms, size, price, short description, image.
  Titles and descriptions in two languages (two columns, or a JSON column).
- Card grid with filters (type, city, bedrooms). Filtering can be JavaScript on the page, or a query string.
- Detail page with a gallery and an "Inquire about this property" button that goes to the contact form.
- Photos: ask the team for REM's real ones. Stock images are for mockups only and must not misrepresent real properties.

### 3. Services page (`services`)
- Two groups, like the landing page: **for owners** and **for property seekers**.
- A card per service (management, furnishing, cleaning, renovation, empty-property checks, 3D rendering, rent a car, sales...).
  The text for most of them already exists in `lang/*/site.php` under `ecosystem` and `paths`. Extend it.
- Each card ends with a button to the contact form for that service.
- Known prices can be shown, but only the ones in the client's brief: short-term management 30%, long-term 50 € per month, empty-property check 25 € per month. Mark them "from" or "indicative".

### 4. About page (`about`)
- Mission, vision, and the four values from the design brief: Total Accountability, Seamless Service, High-End Quality, Client Trust.
- A short "how we work" section and the five companies of the group.

### 5. Nice-to-have, if there is time
- **FAQ accordion** on Services (the current rem.mk has six questions: services, management, pricing, short-term rental, contacting from abroad, sending property details). Ask the client for the answers.
- **Before / after renovation slider**: a pure JavaScript component with a draggable divider. The marketing brief suggests "property transformation stories".
- **Footer polish:** add the Brainster Next logo, and an Instagram icon.

## Not yours
`/invest` (the REM Invest investor portal) is Ana's. Leave its route and placeholder as they are.

## Before you finish
- Click through every page in **both** languages. A key missing in one language shows as the key text (for example `site.services.title`).
- Check mobile width (about 390 px), in the browser's responsive mode.
