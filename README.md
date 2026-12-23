# Jyotish Anushandhan

**[Visit the live website](https://jyotish-anushandhan.vercel.app/)** ? [Daily horoscope](https://jyotish-anushandhan.vercel.app/dailyhoroscope.html) ? [Contact](https://jyotish-anushandhan.vercel.app/contact.html)

A PHP website for an astrology practice in Lucknow. Visitors can browse English and Hindi content, read zodiac profiles, explore Vastu and gemstone guidance, view consultation plans and find contact details.

## Run locally

Use PHP 8.1 or newer with a modern browser. PHP 8.1.25 was used for local testing. The site renders directly from PHP files and local assets. No Composer, npm build or database setup is required.

### XAMPP on Windows

1. Place the project in `C:\xampp\htdocs\astrology`. The file `index.php` should be directly inside that folder.
2. Start Apache from the XAMPP Control Panel.
3. Open [the homepage](http://localhost/astrology/). If Apache uses a custom port, include it in the URL, for example `http://localhost:8080/astrology/`.

### PHP development server

From the folder containing this README, run

```powershell
php -S 127.0.0.1:8000
```

Open [the local preview](http://127.0.0.1:8000/) and press Ctrl+C in the terminal to stop it. If PHP is missing from PATH, use `C:\xampp\php\php.exe -S 127.0.0.1:8000`.

If localhost returns 404, check that Apache serves the correct document root or use the PHP development server. Opening PHP files directly in a browser skips server-side rendering.

## Where to edit

| File | Purpose |
| --- | --- |
| `index.php` | Homepage sections, profile, zodiac cards, services and testimonials |
| `include/header.php` | Navigation and shared assets |
| `include/intro.php` | Original hand illustration, rotating banner and appointment links |
| `include/footer.php` | Contact details, resource links and sun sign form |
| `assets/css/theme.css` | Small layout fixes for the top navigation, banner, mobile pages and footer |
| `assets/css/style.css` | Original template colours, typography and backgrounds |
| `assets/js/site.js` | Menu, homepage slider and approximate sun sign calculation |
| `dailyhoroscope.php` | Manually maintained horoscope content |
| `appointments.php`, `contact.php`, `pricing.php` | Consultation forms and pricing |
| `assets/images/` | Images, icons and background artwork |

Keep PHP files encoded in UTF-8 to preserve Hindi text. Some content pages also have inline styles. Check those when a shared style appears to have no effect.

## Vercel deployment

The live site is a static snapshot. The PHP files remain the source for local development. The initial release was published with the Vercel CLI. Pushing a commit to GitHub does not automatically publish a release.

Run the following commands in a fresh checkout using Node.js 22 or newer. The build has no npm dependencies.

```powershell
node build.mjs
php -S 127.0.0.1:8080 -t dist
```

Open [the static preview](http://127.0.0.1:8080/) and check navigation, images and both languages. Stop the preview with Ctrl+C.

`build.mjs` expands the shared PHP includes, inserts the copyright year at build time, rewrites page links to HTML and copies referenced assets. It stops on unhandled PHP. If you add server-side logic, update the deployment architecture first.

To publish an update with the Vercel CLI, sign in with the project owner account. Build into a fresh output folder so outdated files cannot be included. Link only the rendered output to the existing project.

```powershell
$release = Join-Path $env:TEMP ([guid]::NewGuid().ToString())
node build.mjs $release
if ($LASTEXITCODE -ne 0) { throw "Build failed" }
vercel link --cwd $release --project jyotish-anushandhan
if ($LASTEXITCODE -ne 0) { throw "Project link failed" }
vercel deploy --cwd $release --prod
```

## Current limitations

- Appointment, enquiry, booking and subscription forms point to missing `submit_*.html` endpoints. They do not save requests, send email or confirm bookings. Use the listed phone number or email address to contact the practice. Connect and test backend endpoints before accepting form submissions.
- The footer estimates a Western sun sign using fixed calendar cutoffs in the browser. It does not calculate a Vedic birth chart.
- Review contact information, pricing, testimonials and statistics. Horoscope content needs manual updates.
- Bootstrap, jQuery and Slick are bundled locally. External fonts, icon libraries, Chart.js and YouTube embeds require network access. The specialities chart has a text fallback.

## Quick checks

Run PHP syntax checks from PowerShell in the project folder.

```powershell
Get-ChildItem -Path *.php, include/*.php | ForEach-Object { php -l $_.FullName }
```

Check the navigation on a phone and desktop. Open a zodiac card, switch languages on the appointment page, check the slider and appointment links, and test the footer with a sample birth date.
