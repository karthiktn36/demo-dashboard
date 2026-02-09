<?php
include "db.php";

/* Honeypot */
if (!empty($_POST['firstname'])) {
    exit;
}

/* Common values */
$form_type = '';
$form_time = $_POST['form_time'] ?? time();
$ip = $_SERVER['REMOTE_ADDR'];

/* Detect form type */
if (isset($_POST['home-btn']))        $form_type = 'home';
if (isset($_POST['product-btn']))     $form_type = 'product';
if (isset($_POST['contact-submit']))  $form_type = 'contact';
if (isset($_POST['get-btn']))         $form_type = 'get';
if (isset($_POST['popup-btn']))       $form_type = 'popup';
if (isset($_POST['location-btn']))    $form_type = 'location';

/* Normalize fields */
$name     = $_POST['namea'] ?? $_POST['name'] ?? '';
$email    = $_POST['hmail'] ?? '';
$mobile   = $_POST['mytbile'] ?? $_POST['number'] ?? '';
$location = $_POST['locao'] ?? $_POST['loc'] ?? '';

$product          = $_POST['prdutsoa'] ?? '';
$product_category = $_POST['firstpro'] ?? '';
$material         = $_POST['meterial'] ?? '';
$ladder_usage     = $_POST['ladere'] ?? '';

$categories = $_POST['categories'] ?? '';
$overlay    = $_POST['overltamil'] ?? '';
$message    = $_POST['messagevw'] ?? '';

/* Insert into single table */
$stmt = $conn->prepare("
    INSERT INTO enquiries
    (form_type, name, email, mobile, location, product, product_category,
     material, ladder_usage, categories, overlay_location, message, form_time, ip_address)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
    "ssssssssssssss",
    $form_type, $name, $email, $mobile, $location,
    $product, $product_category, $material, $ladder_usage,
    $categories, $overlay, $message, $form_time, $ip
);

$stmt->execute();
$stmt->close();

header("Location: thank-you.html");
exit;
?>
