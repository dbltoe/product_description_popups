<?php
/**
 * Product Description Pop-Ups -- plugin manifest.
 *
 * pluginDescription is echoed into Plugin Manager's info box as raw HTML on
 * every release from 1.5.8 to 3.0.0. On 1.5.8, 2.0 and 2.1 it is stored only
 * when Plugin Manager first sees the plugin, so the links below must be right
 * from the first release.
 *
 * @package  ProductDescriptionPopup
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */
// ReadMe opens README.md through the plugin's own admin page: behind the admin login,
// superusers only, in its own window (zencart/zencart#8031). The page enforces that too,
// because Zen Cart 1.5.8-2.1 keep the description they first saw.
$pdpReadmeUrl = 'index.php?cmd=product_description_popup_readme';
// Zen Cart 3.0.0 reads every manifest on every admin page, early (template resolver),
// before admin access is set up: zen_is_superuser() there is a fatal "Undefined constant
// SUPERUSER_PROFILE" that takes down the whole admin. Ask only once that exists.
$pdpShowReadme = true;
if (function_exists('zen_is_superuser') && defined('SUPERUSER_PROFILE')) {
    $pdpShowReadme = zen_is_superuser();
}
$pdpGithubUrl = 'https://github.com/dbltoe/product_description_popups';
// Permalink to the support thread's opening post.
$pdpForumUrl = 'https://www.zen-cart.com/threads/207083?page=1#post-1344943';

$pdpButtonGap = '6px';
$pdpLinks =
    '<div style="margin:10px 0 0;padding:0 0 0 ' . $pdpButtonGap . '">'
    . ($pdpShowReadme
        ? '<a href="' . $pdpReadmeUrl . '" target="_blank" rel="noopener noreferrer"'
          . ' class="btn btn-primary" role="button"'
          . ' style="margin:0 ' . $pdpButtonGap . ' 0 0">ReadMe</a>'
        : '')
    . '<a href="' . $pdpGithubUrl . '" target="_blank" rel="noopener noreferrer"'
    . ' class="btn btn-primary" role="button"'
    . ' style="margin:0 ' . $pdpButtonGap . ' 0 0">GitHub</a>'
    . ($pdpForumUrl !== ''
        ? '<a href="' . $pdpForumUrl . '" target="_blank" rel="noopener noreferrer"'
          . ' class="btn btn-primary" role="button"'
          . ' style="margin:0 ' . $pdpButtonGap . ' 0 0">Forum Support Thread</a>'
        : '')
    . '</div>';

return [
    'pluginVersion' => 'v2.0.2',
    'pluginName' => 'Product Description Pop-Ups',
    'pluginDescription' =>
        'Brings back the editor\'s "open this link in a pop-up window" choice that went away with CKEditor 4. '
        . 'Pick it for any single link in a product or category description, a define page, an EZ-Page or a banner, '
        . 'and that link opens a small window on the storefront: an image sized to fit, or a PDF or page as it is. '
        . 'Adds an "Open in Pop-Up Window" choice to the CKEditor 5 and TinyMCE link dialogs; no core files are changed.'
        . $pdpLinks,
    // plugin_control.author is varchar(64).
    'pluginAuthor' => 'myZenCartZone.com (dbltoe)',
    // ID from the Zen Cart Plugins Library -- the number after "vb" in
    // https://www.zen-cart.com/plugins/product-description-pop-up-vb2427
    // On 1.5.8/2.0/2.1 it is stored only when Plugin Manager first sees the plugin,
    // so it has to be right in the first encapsulated release.
    'pluginId' => 2427,
    'zcVersions' => ['v1.5.8', 'v2.0.0', 'v2.0.1', 'v2.0.2', 'v2.1.0', 'v2.1.1', 'v2.2.0', 'v2.2.1', 'v2.2.2', 'v2.2.3', 'v2.3.0', 'v3.0.0'],
    'changelog' => 'changelog.txt',
    'github_repo' => $pdpGithubUrl,
    'pluginGroups' => [],
];
