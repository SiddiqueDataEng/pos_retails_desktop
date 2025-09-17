# Retail Shop POS (PHP + MySQL)

A lightweight POS for retail with products, stock, sales, Khata (credit ledger), thermal receipts, and a simple license mechanism.

## Requirements
- PHP 8.0+
- MySQL/MariaDB
- Apache with mod_rewrite (WAMP/XAMPP recommended)

## Quick Start
1) Start Apache + MySQL
2) Open installer:
   - `http://YOUR_DOMAIN/pos/scripts/install_wizard.php`
3) Follow the steps:
   - Step 1: Enter DB config; it writes `.env.php`
   - Step 2: Licensing – enter your domain (e.g., `example.com` or `localhost`) and phone, click Generate to get a Request Code
   - Send the Request Code to the developer
   - Developer returns a License JSON
   - Step 3: Paste License JSON and Apply
4) Login:
   - Admin user is created via install/schema (admin/admin123) or as configured

## Licensing – How it works
- The app verifies a `license.json` on boot; if invalid or domain mismatch, access is denied.
- The license is bound to a domain and phone number, signed with the developer key using HMAC-SHA256 over `domain|phone|issued_at`.
- Anti-tamper: If the embedded developer key is changed in code, the app refuses to run.

### Client-side steps
- Run Install Wizard: `scripts/install_wizard.php`
- Step 2 produces a Request Code (base64 JSON with domain, phone, issued_at)
- Send that code to the developer
- Developer returns a signed License JSON
- Step 3: Paste the License JSON and Apply

### Developer-side steps
- Option A: Generate from Request Code
  - `scripts/generate_from_request.php`
  - Paste Request Code → Generate → returns signed License JSON
- Option B: Generate directly (no request code)
  - `scripts/generate_license.php?domain=DOMAIN&phone=PHONE`
- The generated JSON contains:
  ```json
  {
    "developer": "www.softcomputech.com | +92 331 5868725",
    "domain": "example.com",
    "phone": "+923315868725",
    "issued_at": "2025-09-16T08:23:33+00:00",
    "signature": "BASE64_HMAC"
  }
  ```

### License file location
- The applied license is saved to: `license.json` at project root
- On bootstrap, `App\Core\License::enforce()` validates:
  - presence of all fields
  - signature correctness
  - current host equals licensed domain (leading `www.` ignored)

## Printing (Thermal Receipts)
- Choose template in Settings → Receipt Template (Narrow/Wide/Logo)
- Set Receipt Width (px):
  - 280px ≈ 58mm, 320–384px ≈ 80mm
- Templates use `@page { size: <mm> auto; margin:0 }` for real POS printing
- Enable Auto Print to open print dialog automatically after checkout
- Live preview on POS page (right panel) shows current cart using the active template

## Currency & Locale
- Default currency: PKR (Rs.) via `Settings::formatCurrency()`
- Change currency symbol/code in Settings → Currency

## Shortcuts
- Alt+2 Products, Alt+3 Stocks, Alt+4 POS, Alt+5 Khata, Alt+6 Reports, Alt+7 Settings, Alt+P Print
- POS: Enter adds scanned/typed item; +/- adjust quantities quickly

## Developer vs Client Files

### Keep on Client (deployment package)
- Core app (all `src/` code) including `App\Core\License` (enforcement only)
- Public installers for client:
  - `scripts/install_wizard.php` (DB + Request Code + Apply License)
  - `scripts/apply_license.php` (if you want a direct apply page)
- Optional (if allowed in your workflow): `scripts/migrate.php`, `scripts/seed.php`

### Keep Private (developer-only tools)
- `scripts/generate_license.php` (direct license generator)
- `scripts/generate_from_request.php` (license from request code)
- The developer key (embedded in source) MUST NOT change; if you want to remove public generators in client builds, do so, and keep them only in your private environment.

Recommended practice:
- Ship to clients WITHOUT the generator scripts. Keep only the Install Wizard and Apply page. Clients send Request Code to you; you generate license privately and send JSON back.

## Security Notes
- The developer key string: `www.softcomputech.com | +92 331 5868725`
  - Acts as the signing key and anti-tamper marker. Changing it invalidates the app.
- Limit access to generator scripts in your dev environment or remove them from client builds.
- License is domain-bound; ensure clients access the site with the licensed host.

## File Map (key files)
- `index.php` – Front controller/router
- `src/bootstrap.php` – Autoload, config boot, license enforcement
- `src/Core/License.php` – License verification
- `scripts/install_wizard.php` – DB + licensing wizard
- `scripts/apply_license.php` – Paste license JSON and save
- `scripts/generate_from_request.php` – DEV: paste request code → license JSON
- `scripts/generate_license.php` – DEV: quick license generator
- `src/Views/sales/receipts/` – Thermal receipt templates (narrow/wide/logo)

## Troubleshooting
- "License signature mismatch": generate the license for the exact domain shown in the browser (e.g., `localhost`, `127.0.0.1`, or your vhost). Ensure phone matches exactly. Re-apply JSON.
- "Incomplete license": `license.json` is missing one of the required fields. Re-apply complete JSON.
- Printing cuts incorrectly: adjust Receipt Width in Settings and ensure print dialog uses Margins=None, Scale=100%, and no headers/footers.

## Support
Developer: www.softcomputech.com | +92 331 5868725
