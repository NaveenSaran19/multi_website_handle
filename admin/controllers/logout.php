<?php
/**
 * Logout Controller
 */

init_session();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to login
redirect('/multiple%20web/admin/login');
