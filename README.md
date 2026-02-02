=== RS Todo ===
Contributors: shakil
Tags: custom-theme, rest-api, todo, dashboard, framework, modern
Requires at least: 6.0
Tested up to: 6.4
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPL v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A fully custom WordPress theme built with a framework-like architecture using REST API, custom database tables, and modern JavaScript. No third-party plugin dependency.

== Description ==

RS Todo is a modern, fully custom WordPress theme designed to demonstrate a framework-style architecture inside WordPress without relying on third-party plugins.

The theme uses:
* WordPress REST API for all data operations
* Custom database tables for todos and likes
* Custom authentication system (login, register, logout)
* Public feed with like system
* User profiles
* Dashboard-based UI
* Clean separation of concerns (Controllers, Repositories, Helpers)

This theme is ideal for learning advanced WordPress architecture, REST-driven frontend development, and building application-style themes.

== Features ==

* Custom user authentication using REST API
* Todo management (create, update, delete)
* Public feed with like/unlike system
* User profile pages
* Dashboard for logged-in users
* Custom database tables
* Framework-style folder structure
* No plugin dependency
* Secure cookie + nonce based REST authentication
* Helper-based sanitization and validation

== Installation ==

1. Upload the `rs-todo` theme folder to `/wp-content/themes/`
2. Activate the theme from **Appearance → Themes**
3. Make sure pretty permalinks are enabled
4. Create required pages:
   - Login
   - Register
   - Dashboard
   - Feed
   - Profile
   - User List

== Usage ==

After activating the theme:

1. Register a new user
2. Login using the custom login page
3. Access the dashboard to manage todos
4. View public todos on the feed page
5. Like or unlike public todos
6. Visit user profiles

All interactions are handled via REST API and JavaScript.
