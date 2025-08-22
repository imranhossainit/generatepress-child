GeneratePress Child Theme
=========================

Version: 1.0.0
Built: 2025-08-22

INSTALL
-------
1) Download the ZIP and upload via WP Admin → Appearance → Themes → Add New → Upload Theme.
   Or unzip locally and upload the folder to: /wp-content/themes/

2) Activate: "GeneratePress Child". Make sure the parent theme "GeneratePress" is installed.

CUSTOMIZATION
-------------
- Add custom CSS in this file: style.css (below the header).
- Add PHP (hooks, shortcodes) in: functions.php

HOOKS WITH GENERATEPRESS
------------------------
Use Appearance → Elements → Hook to insert the shortcode at places like:
- generate_after_header
- generate_before_content
- generate_after_footer