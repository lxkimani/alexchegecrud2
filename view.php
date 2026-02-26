
<?php
// Include database connection
include('dbconnection.php');

// Delete Record
if (isset($_GET['delid'])) {

    $rid = intval($_GET['delid']);

    $stmt = $con->prepare("DELETE FROM tblusers WHERE ID = ?");
    $stmt->bind_param("i", $rid);

    if ($stmt->execute()) {
        echo "<script>alert('Data deleted successfully');</script>";
        echo "<script>window.location.href='index.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error deleting record');</script>";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>User Management</title>

<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Varela+Round">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>

<style>
body {
    color: #566787;
    background: #f5f5f5;
    font-family: 'Roboto', sans-serif;
}
.table-wrapper {
    min-width: 1000px;
    background: #fff;
    padding: 20px;
    margin: 30px 0;
    box-shadow: 0 1px 1px rgba(0,0,0,.05);
}
.table-title h2 {
    margin: 5px 0 0;
    font-size: 24px;
}
table.table td:last-child {
    width: 130px;
}
table.table td a {
    margin: 0 5px;
}
</style>
</head>

<body>
<div class="container-xl">
<div class="table-wrapper">

<div class="row mb-3">
<div class="col-sm-6">
<h2>User <b>Management</b></h2>
</div>
<div class="col-sm-6 text-right">
<a href="insert.php" class="btn btn-secondary">
<i class="material-icons">&#xE147;</i>
<span>Add New User</span>
</a>
</div>
</div>

<table class="table table-striped table-hover">
<thead>
<tr>
<th>#</th>
<th>Name</th>
<th>Email</th>
<th>Mobile Number</th>
<th>Created Date</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php
$ret = mysqli_query($con, "SELECT * FROM tblusers");
$cnt = 1;

if (mysqli_num_rows($ret) > 0) {
    while ($row = mysqli_fetch_assoc($ret)) {
?>
<tr>
<td><?php echo $cnt; ?></td>
<td><?php echo htmlspecialchars($row['FirstName']) . " " . htmlspecialchars($row['LastName']); ?></td>
<td><?php echo htmlspecialchars($row['Email']); ?></td>
<td><?php echo htmlspecialchars($row['MobileNumber']); ?></td>
<td><?php echo htmlspecialchars($row['CreationDate']); ?></td>
<td>
<a href="read.php?viewid=<?php echo $row['ID']; ?>" class="view" title="View" data-toggle="tooltip">
<i class="material-icons">&#xE417;</i>
</a>

<a href="edit.php?editid=<?php echo $row['ID']; ?>" class="edit" title="Edit" data-toggle="tooltip">
<i class="material-icons">&#xE254;</i>
</a>

<a href="index.php?delid=<?php echo $row['ID']; ?>" 
   class="delete" 
   title="Delete" 
   data-toggle="tooltip"
   onclick="return confirm('Do you really want to delete this record?');">
<i class="material-icons">&#xE872;</i>
</a>
</td>
</tr>
<?php
$cnt++;
}
} else {
?>
<tr>
<td colspan="6" class="text-center text-danger">No Record Found</td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
</div>

<script>
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();
});
</script>

</body>
</html>