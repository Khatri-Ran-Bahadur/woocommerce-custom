# WooCommerce Premium Pages

A lightweight and modular WordPress plugin that allows administrators to restrict specific pages to "Premium Members" without requiring heavy e-commerce frameworks like WooCommerce or LearnDash.

## Features

- **Modular Architecture**: Built with a senior-level, class-based PSR-4 structure.
- **Page Restriction**: Adds a "Premium Restriction" meta box to the Page editor.
- **User Management**: Custom admin screen under **Users > Premium Members** to manually grant or revoke access.
- **Secure Redirection**: Automatically intercepts restricted pages and redirects unauthorized visitors to `/premium-required`.
- **REST API**: Custom endpoint to list all restricted pages, secured with WordPress Application Passwords.

---

## Installation & Setup

1. **Activate the Plugin**: Upload the plugin to your `wp-content/plugins/` directory and activate it.
2. **Local Development (HTTP)**: If your local site doesn't use HTTPS (e.g., `http://wordpress.test`), add the following line to your `wp-config.php` to enable Application Passwords:
   ```php
   define( 'WP_ENVIRONMENT_TYPE', 'local' );
   ```
3. **Configure Redirect Page**: Create a new WordPress page with the slug `premium-required`. This is where unauthorized users will be sent.

---

## Usage Guide

### 1. Restrict a Page
- Go to **Pages > All Pages** and edit a page.
- In the right-hand sidebar, find the **Premium Restriction** box.
- Check **Restrict to Premium Members** and save the page.

### 2. Manage Member Access
- Go to **Users > Premium Members**.
- You will see a list of all users. Check the **Premium Access** box for users you want to grant access to.
- Click **Save Changes**.

---

## API Documentation

The plugin provides a secure REST API endpoint to retrieve a list of all restricted pages.

- **Endpoint**: `GET /wp-json/myplugin/v1/premium-pages`
- **Authentication**: Required (Use [WordPress Application Passwords](https://make.wordpress.org/core/2020/11/05/application-passwords-integration-guide/)).

### Example Request (cURL)
```bash
curl -X GET http://wordpress.test/wp-json/myplugin/v1/premium-pages \
    -u "your_admin_username:your_application_password"
```

### Example Response
```json
[
    {
        "id": 42,
        "title": "Advanced PHP Course"
    }
]
```

---

## Technical Details

- **Namespace**: `Inc\`
- **Minimum Requirements**: PHP 7.4+, WordPress 5.6+
- **Author**: Ran Bahadur kc
- **License**: GPL
