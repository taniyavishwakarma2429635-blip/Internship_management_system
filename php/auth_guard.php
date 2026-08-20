<?php
// Include this at the top of any page that requires the company to be logged in.
if (!isset($_SESSION['company_id'])) {
    header("Location: php/login.php");
    exit;
}
