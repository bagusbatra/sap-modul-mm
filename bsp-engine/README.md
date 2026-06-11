# BSP Engine

Mini-framework PHP murni (tanpa Composer/dependency apapun) yang meniru
struktur dan perilaku **SAP Business Server Pages (BSP) — "Page with Flow
Logic"**: multi-page, server-side rendering, form submit, session handling,
navigation tree, toolbar SAP GUI, status bar, dan message area.

> ⚠️ **Engine ini sengaja belum berisi fitur SAP MM apapun** (PR/PO/dll).
> Tahap ini murni infrastruktur/engine BSP. Lihat halaman **About** di dalam
> aplikasi untuk penjelasan arsitektur lengkap.

## Menjalankan

Opsi 1 — PHP built-in server:

```bash
php -S localhost:8000 -t bsp-engine/public
```

Lalu buka `http://localhost:8000/`.

Opsi 2 — XAMPP/Apache: salin/symlink folder project ke `htdocs`, lalu buka
`http://localhost/<project>/bsp-engine/` (akan redirect ke `public/index.php`)
atau langsung `http://localhost/<project>/bsp-engine/public/`.

Login dengan username apa saja (password diabaikan, ini hanya simulator).

## Struktur Folder

```
bsp-engine/
  public/
    index.php        ← front controller (entry point)
    css/bsp.css       ← tema SAP GUI
    js/bsp.js         ← toggle navtree, auto-focus command field
  core/               ← engine inti
    Application.php   ← front controller / request lifecycle
    Router.php        ← resolve ?page=... ke page class
    Session.php       ← logon, sy-uname/sy-mandt/sy-sysid, data bag
    MessageManager.php← SAP message area (S/E/W/I)
    Navigation.php    ← navigation tree helper
    BspPage.php       ← abstract page (Flow Logic lifecycle)
    View.php          ← renderer (layout/component/template)
  config/
    pages.php         ← page registry (id → class, file, auth)
    navigation.php    ← navigation tree (Easy Access)
  pages/              ← page classes (event handlers)
  pages/templates/    ← HTML fragment per halaman

layouts/              ← layout utama (main.php, login.php)
components/           ← toolbar, navtree, statusbar, message_area
```

## Request Lifecycle (ala BSP Flow Logic)

1. `public/index.php` → `Application::run()`
2. Parse OK-Code dari field `okcode` (mendukung `/n<page>`, `/nhome`, `/nex`/`/nend`)
3. `Router::resolve(?page=...)` → tentukan page class + apakah butuh login
4. Auth guard: redirect ke `login` jika belum logon
5. `Page::onInitialization()` — selalu jalan
6. Jika request POST → `Page::onInputProcessing()` — proses form / OK-Code,
   bisa set message (`MessageManager`) atau memanggil `navigate($pageId)`
7. Jika `navigate()` dipanggil → redirect (`Location:`) ke halaman tujuan
   (analog `_m_navigation->next_page()`)
8. `Page::onLayout()` → siapkan variabel untuk template, render
   `pages/templates/<page>.php`
9. `View::renderLayout('main', ...)` — bungkus dengan toolbar, navigation
   tree, message area, dan status bar (atau `layouts/login.php` untuk
   halaman logon)

## Konsep BSP → Implementasi

| Konsep SAP BSP | Implementasi |
|---|---|
| `OnInitialization` | `BspPage::onInitialization()` |
| `OnInputProcessing` | `BspPage::onInputProcessing()` (hanya saat POST) |
| `OnLayout` | `BspPage::onLayout()` + `pages/templates/*.php` |
| OK-Code / Command field | field `okcode`, `BspPage::ok()`, `/n<page>`, `/nex` |
| `_m_navigation->next_page()` | `BspPage::navigate($pageId)` → redirect |
| `MESSAGE ... TYPE 'S'/'E'/'W'/'I'` | `MessageManager::addSuccess/addError/addWarning/addInfo()` |
| Session/Application Class attributes | `Session::set()/get()/has()/remove()/all()` |
| SAP Easy Access / Navigation Tree | `config/navigation.php` + `components/navtree.php` |
| SAP GUI Standard Toolbar | `components/toolbar.php` |
| SAP GUI Status Bar | `components/statusbar.php` |
| BSP Page (.htm) | page class (`pages/*.php`) + template (`pages/templates/*.php`) |
| BSP Application (multi-page) | `public/index.php` + `Router` + `config/pages.php` |

## Menambah Halaman Baru

1. Buat class di `pages/MyPage.php` extends `BspEngine\Pages` namespace,
   `extends BspPage`, implement `onLayout()` dan `template()`.
2. Buat template di `pages/templates/my-page.php`.
3. Daftarkan di `config/pages.php`:
   ```php
   'my-page' => [
       'class' => \BspEngine\Pages\MyPage::class,
       'file'  => __DIR__ . '/../pages/MyPage.php',
       'auth'  => true,
   ],
   ```
4. (Opsional) tambahkan entry ke `config/navigation.php` agar muncul di
   navigation tree.

## Demo Pages

- **Home** — halaman awal setelah logon, contoh `Session::set/get`.
- **Message Area** — tombol untuk memicu pesan S/E/W/I.
- **Form & OK-Code** — form MATNR/MENGE/MEINS dengan tombol Check/Save/Clear/Back,
  contoh validasi dan OK-Code handling.
- **Session Data** — set/clear data session secara manual.
- **About** — penjelasan arsitektur engine ini.
