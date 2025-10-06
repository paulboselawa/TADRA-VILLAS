<?php
ob_start();
session_start();

require 'lib/phpPasswordHashing/passwordLib.php';
require 'app/DB.php';
require 'app/Util.php';
require 'app/dao/CustomerDAO.php';
require 'app/dao/BookingDetailDAO.php';
require 'app/models/RequirementEnum.php';
require 'app/models/Customer.php';
require 'app/models/Booking.php';
require 'app/handlers/CustomerHandler.php';
require 'app/handlers/BookingDetailHandler.php';

$username = null;
$isSessionExists = false;
$isAdmin = [];

if (isset($_SESSION["username"])) {
    $username = $_SESSION["username"];
    $cHandler = (new CustomerHandler())->getCustomerObj($_SESSION["accountEmail"]);

    $bdHandler = new BookingDetailHandler();
    $cBookings = $bdHandler->getCustomerBookings($cHandler);

    $isSessionExists = true;
    $isAdmin = $_SESSION["authenticated"];
}

if (isset($_SESSION["isAdmin"]) && isset($_SESSION["username"])) {
    $isSessionExists = true;
    $username = $_SESSION["username"];
    $isAdmin = $_SESSION["isAdmin"];
}

// SECURITY NOTE: don't trust $_COOKIE['is_admin'] for access control
// Always rely on $_SESSION or DB validation

// Pass data to the view
include 'views/home.view.php';