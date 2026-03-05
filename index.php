<?php
// index.php
require_once 'includes/session.php';

if (isLoggedIn()) {
    header("Location: chat.php");
} else {
    header("Location: login.php");
}
exit;
