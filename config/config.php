<?php
/**
 * Global site configuration.
 * This file must be included on every page (directly or via functions.php).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ----- Site-wide constants -----
define('SITE_NAME', 'Kanoon Sathi');           // "Nyaya Sathi" = "Justice Companion" in Nepali
define('SITE_TAGLINE', 'Legal Assistance for Every Nepali');

// BASE_URL: change this to match your server folder if not running at root
define('BASE_URL', '/legal-assistant-nepal');

require_once __DIR__ . '/database.php';
