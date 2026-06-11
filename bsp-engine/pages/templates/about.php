<div class="sap-content-block">
    <h2>ℹ️ About — BSP Engine Architecture</h2>

    <p>Engine ini adalah simulator ringan yang meniru struktur &amp; perilaku
        <strong>SAP Business Server Pages (BSP) — "Page with Flow Logic"</strong>
        menggunakan PHP murni (tanpa framework).</p>

    <table class="sap-table">
        <thead>
            <tr><th>Konsep SAP BSP</th><th>Implementasi pada Engine ini</th></tr>
        </thead>
        <tbody>
            <tr>
                <td><code>OnInitialization</code></td>
                <td><code>BspPage::onInitialization()</code> — selalu dijalankan di awal request</td>
            </tr>
            <tr>
                <td><code>OnInputProcessing</code></td>
                <td><code>BspPage::onInputProcessing()</code> — dijalankan saat method = POST (form submit)</td>
            </tr>
            <tr>
                <td><code>OnLayout</code></td>
                <td><code>BspPage::onLayout()</code> + content template di <code>pages/templates/*.php</code></td>
            </tr>
            <tr>
                <td>OK-Code / Command field</td>
                <td>field form <code>okcode</code>, dibaca via <code>BspPage::ok()</code>;
                    mendukung <code>/n&lt;page&gt;</code> untuk navigasi langsung dan
                    <code>/nex</code> untuk logoff</td>
            </tr>
            <tr>
                <td><code>_m_navigation->next_page()</code></td>
                <td><code>BspPage::navigate($pageId)</code> → HTTP redirect ke <code>?page=&lt;pageId&gt;</code></td>
            </tr>
            <tr>
                <td><code>MESSAGE ... TYPE 'S'/'E'/'W'/'I'</code></td>
                <td><code>MessageManager::addSuccess/addError/addWarning/addInfo()</code>,
                    disimpan sebagai flash message di session lalu dirender oleh
                    komponen <code>message_area</code></td>
            </tr>
            <tr>
                <td>BSP Session / Application Class attributes</td>
                <td><code>Session::set()/get()/has()/remove()</code> — data bag per-session</td>
            </tr>
            <tr>
                <td>SAP Easy Access / Navigation Tree</td>
                <td><code>config/navigation.php</code> + komponen <code>navtree.php</code></td>
            </tr>
            <tr>
                <td>SAP GUI Standard Toolbar</td>
                <td>komponen <code>toolbar.php</code> (menu bar, Command field, tombol Save/Back/Exit/dst)</td>
            </tr>
            <tr>
                <td>SAP GUI Status Bar</td>
                <td>komponen <code>statusbar.php</code> (System/Client/User/Program/Transaction/waktu)</td>
            </tr>
            <tr>
                <td>BSP Page (.htm)</td>
                <td>file PHP per halaman di <code>bsp-engine/pages/*.php</code> (class) +
                    <code>pages/templates/*.php</code> (HTML)</td>
            </tr>
            <tr>
                <td>BSP Application (multi-page)</td>
                <td>front controller <code>public/index.php</code> + <code>Router</code> +
                    <code>config/pages.php</code></td>
            </tr>
        </tbody>
    </table>

    <h3>Struktur Folder</h3>
    <pre>
bsp-engine/
  public/index.php        ← front controller (entry point)
  core/                    ← engine inti (Application, Router, Session,
                              BspPage, MessageManager, Navigation, View)
  config/                  ← page registry & navigation tree
  pages/                   ← page classes (event handler ala Flow Logic)
  pages/templates/         ← HTML fragment per halaman (ala bagian Layout BSP)
layouts/                   ← layout utama (toolbar + navtree + content + status bar)
components/                ← komponen UI reusable (toolbar, navtree, statusbar,
                              message area)
    </pre>

    <h3>Request Flow</h3>
    <pre>
Browser → public/index.php → Application::run()
  1. Parse OK-Code (incl. /n&lt;page&gt;, /nex)
  2. Router::resolve(?page=...) → page class + auth requirement
  3. Auth guard → redirect ke 'login' jika belum logon
  4. Page::onInitialization()
  5. (jika POST) Page::onInputProcessing()  → bisa set message / navigate()
  6. jika navigate() dipanggil → redirect (mirip next_page)
  7. Page::onLayout() → render content template
  8. View::renderLayout('main', ...) → toolbar + navtree + message area
     + content + status bar
    </pre>

    <p class="sap-hint">⚠️ Engine ini sengaja <strong>belum berisi fitur SAP MM</strong>
        apapun (PR/PO/dll). Fokus tahap ini murni pada infrastruktur/engine BSP:
        multi-page, server-side rendering, form submit, session handling,
        navigation tree, toolbar, status bar, dan message area.</p>
</div>
