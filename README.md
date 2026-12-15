# Complete Local WordPress Development Setup

**Author:** Umaima Shahid  **Registration No.:** DEC26-WD08-16  **Date:** December 2026

A local WordPress development environment with a custom database configuration, the Astra parent theme, an Astra Child theme, 5 plugins, 5 action hooks, 3 filter hooks and a custom user role.

## 1. Requirements

| Tool | Purpose |
| --- | --- |
| LocalWP | Local server (PHP, MySQL, web server) |
| WordPress (latest) | CMS |
| Visual Studio Code | Code editor |
| Git and GitHub | Version control |
| Xbox Game Bar or OBS, CapCut | Demo video |

## 2. Environment setup (LocalWP)

1. Install LocalWP from localwp.com.
2. Click **+ Create a new site**. Name it `wp-dev-setup`.
3. Choose **Custom** environment: PHP 8.2 or newer, nginx or Apache, MySQL 8.
4. Set a WordPress admin username and a strong password.
5. Open the site with **WP Admin** and check **Settings, General**.

## 3. Custom database configuration

1. In LocalWP open the site, then the **Database** tab and **Adminer** (or phpMyAdmin).
2. Create the database `aima_wp_dev` with collation `utf8mb4_unicode_ci`, and the user `aima_dev`.
3. Edit `wp-config.php` using `docs/wp-config-custom.php` as the guide:
   - `DB_NAME`, `DB_USER`, `DB_PASSWORD`
   - `$table_prefix = 'aima_';`
   - `WP_DEBUG`, `WP_DEBUG_LOG`, `WP_ENVIRONMENT_TYPE`
4. Reload the site. In Adminer the tables now start with `aima_`.

> Take a copy of the original `wp-config.php` first. If the site breaks, restore it.

## 4. Theme and plugins

- **Parent theme:** Astra (Appearance, Themes, Add New).
- **Child theme:** `wp-content/themes/astra-child` (this repository).
- **Plugins (5):**

| Plugin | Purpose |
| --- | --- |
| Yoast SEO | Search engine optimisation |
| UpdraftPlus | Backup and restore |
| Forminator | Contact forms |
| Query Monitor | Debugging hooks, queries and PHP errors |
| Wordfence Security | Firewall and login security |

## 5. Child theme

`style.css` contains the header (`Template: astra`) and custom styles. `functions.php` enqueues the child stylesheet after the parent stylesheet (handle `astra-theme-css`) and uses the file modified time as the version so browsers reload changes.

## 6. Hooks in functions.php

| # | Type | Hook | Purpose |
| --- | --- | --- | --- |
| 1 | Action | `wp_enqueue_scripts` | Enqueue child styles |
| 2 | Action | `after_setup_theme` | Add theme supports |
| 3 | Action | `wp_body_open` | Notice bar at the top |
| 4 | Action | `wp_footer` | Footer credit |
| 5 | Action | `after_switch_theme` | Create the custom role |
| 6 | Filter | `excerpt_length` | Excerpts of 20 words |
| 7 | Filter | `excerpt_more` | Custom read more text |
| 8 | Filter | `body_class` | Add class `aima-child` |

(`switch_theme` also removes the role on deactivation.)

## 7. Custom user role

Role **Content Reviewer** (`content_reviewer`): can read and edit posts, including other people's posts, but **cannot publish, delete or upload files**. The Editor role also receives one extra capability, `manage_options_lite`.

To test: activate the child theme, then **Users, Add New**, choose *Content Reviewer*, log in as that user and open Posts. Edit works, but the Publish button becomes *Submit for Review*.

## 8. Installing this repository

1. Install the parent theme Astra and the 5 plugins from the WordPress dashboard.
2. Copy `wp-content/themes/astra-child` into your site's `wp-content/themes/`.
3. Activate **Astra Child** under Appearance, Themes. This creates the role.

## 9. Testing checklist

- [ ] Notice bar at the top of every page
- [ ] Footer credit line
- [ ] Body has class `aima-child` (right-click, Inspect)
- [ ] Blog excerpts are short and end with "Read more"
- [ ] Content Reviewer cannot publish
- [ ] `wp-content/debug.log` exists and shows no errors

## 10. Git commands

```bash
git init
git add .
git commit -m "Add Astra child theme, hooks and custom role"
git branch -M main
git remote add origin https://github.com/umishahid782-commits/wp-dev-setup.git
git push -u origin main
```
