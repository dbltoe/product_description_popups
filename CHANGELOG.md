# Changelog

## v2.0.2 (2026-12-20)

- Tested on Zen Cart 2.0.2, 2.1.1 and 2.2.3, which are now in the manifest's list of supported versions.
- No other changes.

Upgrading: put the v2.0.2 folder beside the old one and click **Upgrade** in **Modules > Plugin Manager**.

## v2.0.1 (2026-12-02)

- **readme.html is replaced by README.md.** The ReadMe button in Plugin Manager opens it inside the admin, for superusers only, in its own window (`index.php?cmd=product_description_popup_readme`); it is no longer a public file under `zc_plugins/`. The same README.md is at the root of the download.
- Nothing changes on the storefront or in the editors.
- The guide has a Donations section.
- The author is listed as myZenCartZone.com (dbltoe).

Upgrading: put the v2.0.1 folder beside the old one and click **Upgrade** in **Modules > Plugin Manager**.

## v2.0.0 (2026-10-23)

- Now a Zen Cart plugin (`zc_plugins`), installed from **Modules > Plugin Manager**. Zen Cart 1.5.8 through 3.0.0, PHP 7.4 through 8.5.
- Puts an **Open in Pop-Up Window** choice back in the editor's link dialog: a switch in CKEditor 5 (Zen Cart 2.1+) and a Class list entry in TinyMCE (2.2+). CKEditor 4 (1.5.8, 2.0) keeps its own Target tab pop-up choice. Offered on the product, category, define page, EZ-Page and banner editors only. No core files are changed.
- PDFs and pages now open in the pop-up window; before, they showed a broken image.
- Works for links that appear after the page has loaded (tabs, quick views).
- A blocked pop-up opens the link normally instead of showing an alert.
- Ctrl/Cmd/Shift/Alt-click and middle-click are left to the browser.
- The window's alt text and title come from the link, not "Product Image".
- Window placement uses the screen's available area (availLeft/availWidth) instead of screen.width, so it no longer assumes the main monitor.
- Escape closes an image window.
- No `document.write()` or inline script in the window, so a Content-Security-Policy doesn't block it.

## v1 (2026-01-29, tag PDP_1)

- `jscript_popup.js` for the template's jscript folder; `class="image-popup"` added by hand.
