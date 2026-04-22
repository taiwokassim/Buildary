<?php
// pgRedirect.php
// *** CLEANED: all payment gateway logic removed ***

$servername = "sql109.infinityfree.com";
$username   = "if0_39358838";
$password   = "OmQuILkQJZ";
$dbname     = "if0_39358838_lms_db";


$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

// Collect posted data
$order_id  = $_POST['order_id'] ?? '';
$stu_email = $_POST['stu_email'] ?? '';
$course_id = $_POST['course_id'] ?? '';
$amount    = $_POST['amount'] ?? '';

if ($order_id && $stu_email && $course_id && $amount) {
    $status     = "TXN_SUCCESS";
    $respmsg    = "Txn Success";
    $order_date = date("Y-m-d");

    $sql = "INSERT INTO courseorder (order_id, stu_email, course_id, status, respmsg, amount, order_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssissis", $order_id, $stu_email, $course_id, $status, $respmsg, $amount, $order_date);

    if ($stmt->execute()) {
        echo "<h2>✅ Order submitted successfully!</h2>";
        echo "<p><strong>Order ID:</strong> $order_id</p>";
        echo "<p><strong>Email:</strong> $stu_email</p>";
        echo "<p><strong>Course ID:</strong> $course_id</p>";
        echo "<p><strong>Amount:</strong> $$amount</p>";
        echo "<a href='checkout.php'>Back to Checkout</a>";
    } else {
        echo "❌ Database Error: " . $stmt->error;
    }
    $stmt->close();
} else {
    echo "❌ Missing required fields in POST (order_id, stu_email, course_id, amount).";
}

$conn->close();
?>

