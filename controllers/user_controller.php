<?php
// customer_controller.php
require_once("../classes/user_class.php");

// Register customer
function register_customer_ctr($fullname, $email, $password, $country, $city, $contact, $role = 2) {
    $customer = new Customer();
    return $customer->add_customer($fullname, $email, $password, $country, $city, $contact, $role);
}

// Edit customer
function edit_customer_ctr($id, $fullname, $email, $country, $city, $contact) {
    $customer = new Customer();
    return $customer->edit_customer($id, $fullname, $email, $country, $city, $contact);
}

// Delete customer
function delete_customer_ctr($id) {
    $customer = new Customer();
    return $customer->delete_customer($id);
}

// Check if email already exists
function check_email_exists_ctr($email) {
    $customer = new Customer();
    return $customer->check_email_exists($email);
}
?>
