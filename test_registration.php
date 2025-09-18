<?php
// Test script to verify registration functionality
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Testing Registration System</h2>";

// Test 1: Database Connection
echo "<h3>1. Testing Database Connection</h3>";
try {
    require_once 'classes/user_class.php';
    $customer = new Customer();
    echo "✅ Database connection successful<br>";
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
    exit;
}

// Test 2: Check if database and table exist
echo "<h3>2. Checking Database Structure</h3>";
try {
    $pdo = new PDO("mysql:host=localhost;dbname=dbforlab", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if customer table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'customer'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Customer table exists<br>";
        
        // Show table structure
        $stmt = $pdo->query("DESCRIBE customer");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "Table structure:<br>";
        foreach ($columns as $column) {
            echo "- " . $column['Field'] . " (" . $column['Type'] . ")<br>";
        }
    } else {
        echo "❌ Customer table does not exist<br>";
    }
} catch (Exception $e) {
    echo "❌ Database check failed: " . $e->getMessage() . "<br>";
}

// Test 3: Test registration function
echo "<h3>3. Testing Registration Function</h3>";
try {
    $test_email = "test_" . time() . "@example.com";
    $customer_id = register_customer_ctr(
        "Test User", 
        $test_email, 
        "password123", 
        "Test Country", 
        "Test City", 
        "1234567890", 
        2
    );
    
    if ($customer_id) {
        echo "✅ Registration successful! Customer ID: " . $customer_id . "<br>";
        
        // Verify the data was inserted
        $stmt = $pdo->prepare("SELECT * FROM customer WHERE customer_id = ?");
        $stmt->execute([$customer_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result) {
            echo "✅ Data verified in database:<br>";
            echo "- Name: " . $result['customer_name'] . "<br>";
            echo "- Email: " . $result['customer_email'] . "<br>";
            echo "- Country: " . $result['customer_country'] . "<br>";
            echo "- City: " . $result['customer_city'] . "<br>";
            echo "- Contact: " . $result['customer_contact'] . "<br>";
            echo "- Role: " . $result['user_role'] . "<br>";
        } else {
            echo "❌ Data not found in database<br>";
        }
    } else {
        echo "❌ Registration failed<br>";
    }
} catch (Exception $e) {
    echo "❌ Registration test failed: " . $e->getMessage() . "<br>";
}

echo "<h3>4. Test Complete</h3>";
echo "<p>If all tests show ✅, your registration system should work correctly.</p>";
echo "<p><a href='login/register.php'>Go to Registration Form</a></p>";
?>
