<?php
// Database Connection
include('dbconnection.php');

if (isset($_POST['submit'])) {

    // Get and sanitize input values
    $fname     = trim($_POST['fname']);
    $lname     = trim($_POST['lname']);
    $contactno = trim($_POST['contactno']);
    $email     = trim($_POST['email']);
    $address   = trim($_POST['address']);

    // Prepare SQL statement (Secure)
    $stmt = $con->prepare("INSERT INTO tblusers (FirstName, LastName, MobileNumber, Email, Address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $fname, $lname, $contactno, $email, $address);

    if ($stmt->execute()) {
        echo "<script>alert('You have successfully inserted the data');</script>";
        echo "<script>window.location.href='index.php';</script>";
        exit();
    } else {
        echo "<script>alert('Something went wrong. Please try again');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>PHP CRUD Operation</title>

<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:400,700">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>

<style>
body {
    color: #fff;
    background: #63738a;
    font-family: 'Roboto', sans-serif;
}
.form-control {
    height: 40px;
    box-shadow: none;
    color: #969fa4;
}
.form-control:focus {
    border-color: #5cb85c;
}
.form-control, .btn {
    border-radius: 3px;
}
.signup-form {
    width: 450px;
    margin: 0 auto;
    padding: 30px 0;
    font-size: 15px;
}
.signup-form h2 {
    color: #636363;
    margin: 0 0 15px;
    text-align: center;
}
.signup-form .hint-text {
    color: #999;
    margin-bottom: 30px;
    text-align: center;
}
.signup-form form {
    color: #999;
    border-radius: 3px;
    margin-bottom: 15px;
    background: #f2f3f7;
    box-shadow: 0px 2px 2px rgba(0,0,0,0.3);
    padding: 30px;
}
.signup-form .form-group {
    margin-bottom: 20px;
}
.signup-form .btn {
    font-size: 16px;
    font-weight: bold;
    min-width: 140px;
}
</style>
</head>

<body>
<div class="signup-form">
<form method="POST">
<h2>Fill Data</h2>
<p class="hint-text">Fill below form.</p>

<div class="form-group">
<div class="row">
<div class="col">
<input type="text" class="form-control" name="fname" placeholder="First Name" required>
</div>
<div class="col">
<input type="text" class="form-control" name="lname" placeholder="Last Name" required>
</div>
</div>
</div>

<div class="form-group">
<input type="text" class="form-control" name="contactno" placeholder="Enter your Mobile Number" required maxlength="10" pattern="[0-9]+">
</div>

<div class="form-group">
<input type="email" class="form-control" name="email" placeholder="Enter your Email ID" required>
</div>

<div class="form-group">
<textarea class="form-control" name="address" placeholder="Enter Your Address" required></textarea>
</div>

<div class="form-group">
<button type="submit" class="btn btn-success btn-lg btn-block" name="submit">Submit</button>
</div>

</form>

<div class="text-center">
View Already Inserted Data!! <a href="view.php">View</a>
</div>

</div>
</body>
</html>