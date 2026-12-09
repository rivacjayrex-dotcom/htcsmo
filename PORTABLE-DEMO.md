# Portable Windows demo

This package runs the Laravel demo on one Windows computer using PHP's local development server and an SQLite database. It does not need Apache, MySQL, Composer, Node.js, or internet access at demo time. It is intended for a classroom demonstration, not public hosting or handling real records.

## Package layout

Copy the complete project into a folder on the USB drive and add a PHP 8.2 or newer Windows x64 ZIP runtime under `runtime\php`. The resulting layout should include:

```text
HTC-Supply-Demo\
  Start Demo.bat
  Prepare Demo.bat
  PORTABLE-DEMO.md
  .env                      (created during preparation; keep private)
  app\ config\ database\ public\ resources\ routes\ storage\ vendor\
  public\build\             (compiled frontend assets)
  runtime\php\php.exe
  runtime\php\php.ini
```

The PHP distribution must include or enable these extensions: `curl`, `fileinfo`, `gd`, `mbstring`, `openssl`, `pdo_sqlite`, `sqlite3`, and `zip`. Enable them in `runtime\php\php.ini` by uncommenting the matching `extension=...` lines. Confirm `extension_dir="ext"` points to the runtime's `ext` folder. Laravel may report any additional missing extension when started.

## Prepare the demo

1. Before packaging, install dependencies and compile the frontend on a development computer (`composer install --no-dev --optimize-autoloader` and `npm ci && npm run build`). Copy the resulting `vendor` and `public\build` folders too; they are excluded from Git.
2. Copy the project and compatible PHP runtime to the USB drive. Do not copy your development `.env`.
3. Run `Prepare Demo.bat` once. It creates a local `.env`, generates an app key, creates the SQLite file, and applies migrations. This step requires writable storage on the drive.
4. Add only approved demonstration supplies and records. For the built-in workflow accounts, set `SEED_ACCOUNT_PASSWORD` to a demo-only password in `.env`, then run `runtime\php\php.exe artisan db:seed --force`. The seeder creates the workflow roles; it does not provide inventory data.
5. Sign in and verify the demo data. Stop the server, then copy the prepared `.env` and `database\database.sqlite` into the final package. Keep the same app key whenever retaining the prepared database.
6. Test the final copy on a separate Windows computer before handing it in.

## Run the demo

Double-click `Start Demo.bat`, wait for the browser to open, and keep the console window running during the presentation. Open `http://127.0.0.1:8000` if the browser does not open automatically. Close the console window to stop the server.

The server listens only on the demo computer, so other devices cannot connect over Wi-Fi. The application, PHP runtime, SQLite database, and local storage must all remain on the USB drive while it runs. Avoid unplugging the drive until the console has closed.

## Important handling notes

- Use fabricated names, email addresses, requests, and stock for the demo. Do not package the live database, real personal information, SMTP/API secrets, or production credentials.
- The bundled workflow seeder assigns the same password to all seeded roles. Set a unique demo-only password before seeding and share it only with the panel as needed.
- Do not publish this package on a network. The built-in PHP server is for local demonstration only.
- PHP is distributed separately from this repository. Include its license and notices and follow the PHP distribution's redistribution terms when copying it to USB.
- If Windows blocks the `.bat` file or PHP runtime, the school's IT policy may prevent portable execution; test with the actual presentation computer in advance.
