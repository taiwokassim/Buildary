<?php
// checkout.php

$servername = "sql109.infinityfree.com";
$username   = "if0_39358838";
$password   = "OmQuILkQJZ";
$dbname     = "if0_39358838_lms_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Fetch courses
$courses = [];
$sql = "SELECT course_id, course_name, course_price FROM course";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $courses[] = $row;
}
$conn->close();

// Generate order ID once here so it's passed to pgRedirect.php
$order_id = "ORDS" . rand(10000,99999) . time();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>




<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 0;
    }
    .checkout-container {
        max-width: 450px;
        margin: 50px auto;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }
    label {
        display: block;
        margin-bottom: 6px;
        font-weight: bold;
        color: #444;
    }
    input[type="email"],
    input[type="number"],
    select {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
    }
    input[readonly] {
        background: #f9f9f9;
        cursor: not-allowed;
    }
    input[type="submit"] {
        width: 100%;
        padding: 12px;
        background: #4CAF50;
        color: white;
        font-size: 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    input[type="submit"]:hover {
        background: #45a049;
    }
</style>


    <script>
    function updateAmount() {
        var select = document.getElementById("course_id");
        var price  = select.options[select.selectedIndex].getAttribute("data-price");
        document.getElementById("amount").value = price;
    }
    </script>
</head>
<body>
    <h2>Checkout Form</h2>
    <form method="post" action="pgRedirect.php">
        <!-- hidden order_id -->
        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">

        <label for="stu_email">Student Email:</label>
        <input type="email" name="stu_email" required><br><br>

        <label for="course_id">Select Course:</label>
        <select name="course_id" id="course_id" onchange="updateAmount()" required>
            <option value="">-- Select a Course --</option>
            <?php foreach ($courses as $c): ?>
                <option value="<?= $c['course_id'] ?>" data-price="<?= $c['course_price'] ?>">
                    <?= htmlspecialchars($c['course_name']) ?> ($<?= $c['course_price'] ?>)
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="amount">Amount:</label>
        <input type="number" id="amount" name="amount" readonly required><br><br>

        <input type="submit" value="Submit Order">
    </form>
</body>
</html>
