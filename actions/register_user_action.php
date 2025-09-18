<?php

header('Content-Type: application/json');

session_start();

$response = array();

// ✅ If user already logged in, block registration
if (isset($_SESSION['customer_id'])) {
    $response['status'] = 'error';
    $response['message'] = 'You are already logged in';
    echo json_encode($response);
    exit();
}

require_once '../controllers/user_controller.php'; // adjust path if needed

// ✅ Collect form data
$fullname = $_POST['fullname'] ?? null;
$email    = $_POST['email'] ?? null;
$password = $_POST['password'] ?? null;
$country  = $_POST['country'] ?? null;
$city     = $_POST['city'] ?? null;
$contact  = $_POST['contact'] ?? null;
$role     = 2; // default = customer

// ✅ Validate required fields (server-side, in case JS fails)
if (!$fullname || !$email || !$password || !$country || !$city || !$contact) {
    $response['status'] = 'error';
    $response['message'] = 'All fields are required';
    echo json_encode($response);
    exit();
}

// ✅ Check if email already exists
if (check_email_exists_ctr($email)) {
    $response['status'] = 'error';
    $response['message'] = 'Email is already registered';
    echo json_encode($response);
    exit();
}

// ✅ Register customer (password will be hashed inside model)
$customer_id = register_customer_ctr($fullname, $email, $password, $country, $city, $contact, $role);

if ($customer_id) {
    $response['status'] = 'success';
    $response['message'] = 'Registered successfully';
    $response['customer_id'] = $customer_id;
} else {
    $response['status'] = 'error';
    $response['message'] = 'Failed to register';
}

echo json_encode($response);
