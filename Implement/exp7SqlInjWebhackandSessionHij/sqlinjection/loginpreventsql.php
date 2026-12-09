<?php
session_start();
$message = "";

if (count($_POST) > 0) {
    $uname = $_POST["user_name"];
    $pass = $_POST["password"];

    // Change 3306 if your XAMPP MySQL runs on another port
    $con = mysqli_connect('127.0.0.1:3306', 'root', '', 'studusers') or die('Unable To connect');

    // Secure Prepared Statement (prevents SQL Injection)
    $sql = "SELECT * FROM login_user WHERE user_name=? and password=?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param('ss', $uname, $pass);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = mysqli_fetch_array($result);

    if (is_array($row)) {
        $_SESSION["id"] = $row['id'];
        $_SESSION["name"] = $row['name'];
    } else {
        $message = "Invalid Username or Password!";
    }
}

if (isset($_SESSION["id"])) {
    header("Location:index.php");
    exit();
}
?>
<html>
<head>
    <title>User Login (SQLi Protected)</title>
</head>
<body>
    <form name="frmUser" method="post" action="" align="center">
        <div class="message"><?php if ($message != "") { echo $message; } ?></div>
        <h3 align="center">Enter Login Details</h3>
        Username:<br>
        <input type="text" name="user_name"><br>
        Password:<br>
        <input type="password" name="password"><br><br>
        <input type="submit" name="submit" value="Submit">
        <input type="reset">
    </form>
</body>
</html>
