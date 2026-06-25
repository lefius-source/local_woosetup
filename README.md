# WooCommerce Bridge Setup (`local_woosetup`)

Automatically configures Moodle Web Services to connect with a WooCommerce store. No manual steps required in Moodle's admin panel.

## What it does

When installed, the plugin automatically:

- Enables Web Services in Moodle
- Enables the REST protocol
- Creates a dedicated Web Service called **"WooCommerce Bridge"**
- Creates a service user `woocommerce_ws`
- Generates a permanent access token
- Registers all required API functions

It then shows a dashboard with the **Moodle URL** and **token** ready to copy and paste into the WordPress plugin.

## Requirements

- Moodle 3.9 or higher
- Site administrator access
- The **WooCommerce Moodle Bridge** plugin installed on your WordPress site

## Installation

1. Download the ZIP and extract it into `/path/to/moodle/local/woosetup/`
2. Go to **Site administration → Notifications** and complete the upgrade
3. The plugin runs automatically on install — Web Services are configured immediately
4. Go to **Site administration → Local plugins → WooCommerce Bridge Setup** to view your token and URL

## WordPress plugin

This plugin configures the **Moodle side** of the connection. To complete the setup, install the companion WordPress plugin:

**[WooCommerce Moodle Bridge — WordPress.org](https://wordpress.org/plugins/woo-moodle-bridge/)**

Or get the Pro version with unlimited courses, custom emails and WhatsApp notifications at:

**[egzlab.com/en/woocommerce-moodle-bridge](https://egzlab.com/en/woocommerce-moodle-bridge/)**

## API functions configured

| Function | Purpose |
|---|---|
| `core_user_create_users` | Create the student account in Moodle |
| `core_user_get_users` | Check if the student already exists |
| `core_user_delete_users` | Remove user on order cancellation |
| `enrol_manual_enrol_users` | Enroll the student in the course |
| `enrol_manual_unenrol_users` | Unenroll on refund or cancellation |
| `core_course_get_courses` | List available courses |
| `core_webservice_get_site_info` | Verify the connection |

## How the full integration works

1. Student buys a course in WooCommerce
2. WordPress plugin calls Moodle REST API using the token from this plugin
3. Moodle creates the user account (if new) and enrolls them in the course
4. Student receives an email with their Moodle login credentials

## Privacy

This plugin does not store or transmit any personal data to external servers. The token and configuration are stored locally in Moodle's own database.

## License

GPL v3 or later — https://www.gnu.org/licenses/gpl-3.0.html

## Author

**EgzLab** — https://egzlab.com
