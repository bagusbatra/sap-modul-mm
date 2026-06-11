document.addEventListener('DOMContentLoaded', function () {
    // Toggle navigation tree folders open/closed.
    document.querySelectorAll('.sap-navtree-folder').forEach(function (folder) {
        folder.addEventListener('click', function () {
            var li = folder.closest('li.has-children');
            if (li) {
                li.classList.toggle('open');
            }
        });
    });

    // Auto-focus the OK-Code / command field, like SAP GUI does.
    var okcode = document.querySelector('.sap-okcode');
    if (okcode) {
        okcode.focus();
    }

    // Tab switching for sap-tabs component.
    document.querySelectorAll('.sap-tab-nav').forEach(function (nav) {
        var tabs = nav.querySelectorAll('.sap-tab');
        tabs.forEach(function (tab) {
            tab.addEventListener('click', function (e) {
                // Don't intercept anchor links (used by some tab navigations).
                if (tab.tagName === 'A') return;

                e.preventDefault();
                var parent = nav.closest('.sap-tabs') || nav.parentElement;
                if (!parent) return;

                // Deactivate all tabs in this nav.
                tabs.forEach(function (t) { t.classList.remove('active'); });
                tab.classList.add('active');

                // Get target from data-tab attribute.
                var target = tab.getAttribute('data-tab');
                if (!target) return;

                // Hide all tab-content panels in this tabs group.
                var contents = parent.querySelectorAll('.sap-tab-content');
                contents.forEach(function (c) { c.classList.remove('active'); });

                // Show the matching panel.
                var panel = parent.querySelector('#tab-' + target);
                if (panel) {
                    panel.classList.add('active');
                }
            });
        });
    });
});
