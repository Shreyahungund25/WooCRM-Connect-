# WooCRM Connect

A PHP/MySQL CRM integration MVP for a WooCommerce store.

## Features
- Dashboard metrics from local CRM database
- Customer create, read, update and delete
- Order list and local status updates
- Communication activity log (logging only; no message is sent)
- WooCommerce REST API import for customers and orders

## Requirements
- XAMPP with Apache, MySQL, PHP cURL extension enabled
- A WordPress store with WooCommerce and REST API credentials for live sync

## Setup
1. Copy this folder to `C:\xampp\htdocs\WooCRM`.
2. In phpMyAdmin, select Import and import `database.sql`. It creates/uses `woocrm_db`.
3. Confirm `config/database.php` matches your local MySQL settings (default XAMPP root password is blank).
4. Open `config/woocommerce.php` and set your store URL, Consumer Key and Consumer Secret.
5. Start Apache and MySQL in XAMPP.
6. Visit `http://localhost/WooCRM/`.

## WooCommerce API
Create keys in WooCommerce > Settings > Advanced > REST API. Use the required access level for your challenge. Credentials remain server-side in `config/woocommerce.php`. Never publish them or share screenshots containing them.

The sync endpoint imports up to 100 customers and 100 orders per request. For larger stores, implement pagination. API access requires a reachable HTTPS store and PHP cURL.

## Limitations / honest demo notes
- Communication module records interactions; it does not send emails/SMS.
- Order status edits in this MVP update the local CRM database only. They are not pushed back to WooCommerce.
- The sync imports customer and order snapshots from WooCommerce into the CRM. It does not implement webhooks or continuous two-way synchronization.
- No production-grade admin authentication, CSRF protection, audit trail or deployment hardening is included. This is a time-boxed challenge MVP; do not deploy publicly without adding these protections.
- If no WooCommerce store is available, use the manual customer workflow and explain that live sync requires store credentials. Do not describe local sample data as live WooCommerce data.
