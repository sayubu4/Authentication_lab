<?php

require_once 'db_connection.php'; // make sure path is correct

class Customer extends DbConnection
{
    private $customer_id;
    private $fullname;
    private $email;
    private $password;
    private $country;
    private $city;
    private $contact;
    private $role;
    protected $db;

    public function __construct($customer_id = null)
    {
        $this->db = parent::connect(); // connect to DB
        if ($customer_id) {
            $this->customer_id = $customer_id;
            $this->loadCustomer();
        }
    }

    // Load a customer by ID
    private function loadCustomer($customer_id = null)
    {
        if ($customer_id) {
            $this->customer_id = $customer_id;
        }
        if (!$this->customer_id) {
            return false;
        }

        $stmt = $this->db->prepare("SELECT * FROM customer WHERE customer_id = ?");
        $stmt->bind_param("i", $this->customer_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if ($result) {
            $this->fullname = $result['customer_name'];
            $this->email    = $result['customer_email'];
            $this->password = $result['customer_pass'];
            $this->country  = $result['customer_country'];
            $this->city     = $result['customer_city'];
            $this->contact  = $result['customer_contact'];
            $this->role     = $result['user_role'];
        }
    }

    // ✅ Create a new customer
    public function add_customer($fullname, $email, $password, $country, $city, $contact, $role = 2)
    {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare("
            INSERT INTO customer 
                (customer_name, customer_email, customer_pass, customer_country, customer_city, customer_contact, user_role) 
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("ssssssi", $fullname, $email, $hashed_password, $country, $city, $contact, $role);

        if ($stmt->execute()) {
            return $this->db->insert_id; // return the new customer ID
        } else {
            // Debugging line (uncomment if needed):
            // echo "SQL Error: " . $stmt->error;
            return false;
        }
    }

    // ✅ Edit existing customer
    public function edit_customer($id, $fullname, $email, $country, $city, $contact)
    {
        $stmt = $this->db->prepare("
            UPDATE customer 
            SET customer_name=?, customer_email=?, customer_country=?, customer_city=?, customer_contact=? 
            WHERE customer_id=?
        ");
        $stmt->bind_param("sssssi", $fullname, $email, $country, $city, $contact, $id);
        return $stmt->execute();
    }

    // ✅ Delete customer
    public function delete_customer($id)
    {
        $stmt = $this->db->prepare("DELETE FROM customer WHERE customer_id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // ✅ Check if email already exists
    public function check_email_exists($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM customer WHERE customer_email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>
