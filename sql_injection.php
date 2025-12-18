<?php
// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "test_db");

if ($conn->connect_error) {
    die("Database connection failed");
}

$result = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];

    // Prepared Statement (الحل الصحيح ضد SQL Injection)
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $result = "User found ✔";
    } else {
        $result = "No user found ✘";
    }

    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SQL Injection Assignment 3</title>
</head>
<body>

<h2>SQL Injection Assignment 3</h2>

<form method="post">
    <label>Enter username:</label><br><br>
    <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>">
    <br><br>
    <button type="submit">Search</button>
</form>

<p><strong>Result:</strong> <?php echo $result; ?></p>

</body>
</html>
