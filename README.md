# Loriva AI — Marketing Website

Multi-page marketing site for **Loriva AI — Your Front Desk, Always On.** Plain PHP 8.2+ with no framework, hand-written CSS and vanilla ES modules. GSAP + ScrollTrigger handle motion and Three.js renders the hero voice orb; both load from CDNs.

## Requirements

- PHP **8.2+** with `mbstring` and `session` (no curl needed; SendGrid is called via PHP streams)
- Apache with `mod_rewrite`, `mod_headers`, `mod_expires`, `mod_deflate` (and optionally `mod_brotli`)
  — or any server that routes clean URLs the same way (see `router.php` for the rules)
- Optional: Composer, only if you send mail over SMTP with PHPMailer

## Quick start (local)

```bash
cp .env.example .env          # then edit values
php -S localhost:8000 router.php
# open http://localhost:8000
```

`router.php` reproduces the `.htaccess` behavior for PHP's built-in server: clean URLs, the 404 page, `sitemap.xml`, and blocked private folders. It is not used in production.

## Deploying on Apache

1. Upload the folder contents to the web root.
2. Create `.env` from `.env.example`. Set `APP_URL` to the live domain.
3. Make `storage/` writable by PHP (`chmod 750 storage`). It holds rate-limit data and, with `MAIL_DRIVER=log`, demo requests. `.htaccess` blocks web access to it.
4. Uncomment the **Force HTTPS** block in `.htaccess`.
5. Update the domain in `robots.txt`.
6. If you serve from a sub-folder, set `APP_BASE_PATH=/sub-folder` in `.env`, set `RewriteBase` and update `ErrorDocument` in `.htaccess`.

## Environment keys (`.env`)

| Key | Purpose |
|---|---|
| `APP_URL` | Absolute base URL for canonical, Open Graph and sitemap links |
| `APP_BASE_PATH` | Sub-folder path, empty at the domain root |
| `CONTACT_EMAIL` | Public contact address |
| `CAL_LINK` | Optional Cal.com event (e.g. `loriva/30min`); adds an "Open in Cal.com" link to the booking pop-up |
| `TRUST_PROXY` | `1` only behind a trusted proxy (uses `X-Forwarded-For` for rate limiting) |
| `MAIL_DRIVER` | `sendgrid`, `smtp` or `log` |
| `MAIL_TO` / `MAIL_FROM` / `MAIL_FROM_NAME` | Recipient and sender for demo requests |
| `SENDGRID_API_KEY` | For `MAIL_DRIVER=sendgrid` |
| `SMTP_HOST` / `SMTP_PORT` / `SMTP_USER` / `SMTP_PASS` / `SMTP_SECURE` | For `MAIL_DRIVER=smtp` |

### Mail setup

- **SendGrid:** set `MAIL_DRIVER=sendgrid` and `SENDGRID_API_KEY`. `MAIL_FROM` must be a verified sender.
- **SMTP:** run `composer require phpmailer/phpmailer`, then set `MAIL_DRIVER=smtp` and the `SMTP_*` keys.
- **Log (development only):** `MAIL_DRIVER=log` appends requests to `storage/demo-requests.log`.

Credentials are read only from `.env`, which is excluded by `.gitignore`. Never commit it.

## "Let's talk" pop-up

`includes/lead-modal.php` holds a contact form on the left (intent pills, name, email, phone with country code) and a 30-minute demo time picker on the right.

- It opens once per visit after `delay_ms`, and whenever someone clicks a "Book a Demo" link. It never auto-opens on `/book-demo`, and without JS it never shows, so `/book-demo` still works.
- Settings live in `$LORIVA['lead_modal']` in `includes/config.php`: `auto_open`, `delay_ms`, bookable hours (`slot_start`/`slot_end`, in the visitor's local time, weekdays only) and `days_ahead`.
- The picked time is sent as a **preferred** slot. Your team confirms it by email, so nothing is booked automatically. The email includes the visitor's local time and the UTC equivalent.
- Set `CAL_LINK` in `.env` to add an "Open in Cal.com" link.
- The CSRF token comes from `handlers/session.php` when the pop-up opens.

## Demo form security

`handlers/demo-request.php` applies these checks:

- POST only (405 otherwise)
- Session CSRF token, rotated after every submission
- Hidden honeypot field (bots get a fake success response)
- Minimum time-to-submit of 3 seconds, timed on the server
- Rate limit on valid submissions: 3 per session and 5 per IP per hour (`includes/forms.php`)
- Server-side validation with length limits and allow-listed select values
- Header-injection guards on the mail subject and reply-to

Both forms (`/book-demo` and the pop-up, `form=lead`) go through the same handler. Fetch submits get JSON back and show an inline `role="status"` message. Without JS the form posts normally, then redirects back with a flash message and keeps the entered values. The form asks for **no patient information** and says so in its helper text.

## Customizing

Every customization point in the code is marked `CUSTOMIZE`.

| What | Where |
|---|---|
| Colors, type scale, radii, motion | `assets/css/tokens.css` |
| Site name, nav, footer links, social links, CDN versions | `includes/config.php` |
| Stats, features, call-flow steps, specialties, tech stack, integrations, testimonials, footer slogans, FAQ | `includes/content.php` |
| Page copy | each page's `.php` file |
| Sample call audio | add `assets/audio/sample-call.mp3` (the dialog falls back to the transcript until it exists) |

### Swapping placeholder stats

In `includes/content.php`, edit `$PROOF_POINTS`:

```php
['label' => 'CALLS ANSWERED', 'value' => '98%', 'caption' => '…', 'icon' => 'arrow-up'],
```

Numeric values such as `98%`, `1.2s` or `$40` count up when scrolled into view. Bracketed placeholders like `[XX]%` render as plain text. Then remove the placeholder note under the proof row in `index.php`. The reliability figures in `technology.php` use the same `statCard()` helper.

### Testimonials

The `$TESTIMONIALS` in `includes/content.php` are **sample quotes** written for layout. They're attributed by role and clinic type, with a specialty icon instead of a face, and a small "Sample quotes" line shows under the carousel. Before launch:

1. Replace them with real quotes your clinics have approved in writing.
2. Optionally add `'name'` and `'photo' => 'assets/img/testimonials/name.webp'` (square, at least 160px), but only with the person's consent.
3. Set `$TESTIMONIALS_ARE_SAMPLES = false` to remove the note.

Don't publish invented quotes or stock photos as real customers. In the US the FTC treats fake testimonials as unlawful.

### Hero rotating lines

Edit `$HERO_LINES` in `includes/content.php`. Lines change every 3.2s (`data-interval` in `index.php`), pause on hover or focus, and crossfade under reduced motion.

## Disabling 3D effects

- **All 3D at once:** set `const DISABLE_3D = true;` at the top of `assets/js/main.js`. This turns off the WebGL orb (the static poster shows instead), tilt cards, the coverflow carousel and the footer waveform.
- **Only the orb:** set `'orb' => false` in a page's `$page` array to skip loading Three.js on that page.
- **Reduced motion:** users with `prefers-reduced-motion: reduce` get the static version automatically: poster orb, no tilt, no parallax, no pinning, and a crossfade for the slogan.
- **Low-power devices:** the orb is skipped when Save-Data is on, or the device reports ≤2 CPU cores or ≤2 GB memory, or WebGL isn't available.

## Copy rules

- Say **"HIPAA-aware"**. Never say "HIPAA certified" or "HIPAA compliant" unless counsel has verified it.
- Never imply medical advice, diagnosis or guaranteed outcomes.
- All stats and testimonials stay placeholders until real data exists.
- Integrations are text wordmarks only. Don't use official logos without a license.

## Before launch

- [ ] Real pilot stats and approved testimonials
- [ ] Legal review of `privacy.php` and `terms.php`, which are placeholder templates
- [ ] Confirm the access model and emergency script on `security.php`, which are marked `CUSTOMIZE`
- [ ] Add the sample call recording
- [ ] Set `APP_URL`, configure the mail driver, enable HTTPS, update `robots.txt`
- [ ] Consider self-hosting GSAP and Three.js, or adding Subresource Integrity hashes to the `<script>` tags in `includes/head.php`
- [ ] Run Lighthouse against the production build

## File map

```
index.php, how-it-works.php, specialties.php, technology.php, security.php,
book-demo.php, privacy.php, terms.php, 404.php, sitemap.php (→ /sitemap.xml)
includes/  config.php · head.php · header.php · footer.php · lead-modal.php · components.php · content.php · forms.php
handlers/  demo-request.php · session.php
assets/css tokens · base · components · sections · footer · lead
assets/js  main.js · hero-orb.js · call-flow.js · footer.js · tilt.js · rotator.js · lead-modal.js · forms.js
assets/img orb-poster.svg · og-image.png · logo-mark.png (header/footer) · logo.png · favicon-32.png · icon-192.png · apple-touch-icon.png
.htaccess · router.php (dev) · robots.txt · .env.example · composer.json
```
