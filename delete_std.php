<?php include('includes/header.php') ?>
<?php include('includes/dbconnect.php') ?>

<?php
if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $query = "DELETE FROM `students` WHERE id = $id";
    $result = mysqli_query($php_connection, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($php_connection));
    }
    header("Location: index.php?delete_msg=Student deleted successfully");
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM `students` WHERE id = $id";
$result = mysqli_query($php_connection, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($php_connection));
}
$row = mysqli_fetch_assoc($result);
?>
<div class="container-sm">
    <form action="delete_std.php" method="post">
        <div class="alert alert-danger" role="alert">
            Do you really want to delete this students :
            <br>
            <br>
            <strong>First name:</strong> <?php echo $row['f_name'] ?>
            <br>
            <strong>Last name:</strong> <?php echo $row['l_name'] ?>
            <br>
            <strong>Age:</strong> <?php echo $row['age'] ?>
            <input type="hidden" name="id" value="<?php echo $id ?>">
        </div>
        <a href="index.php" class="btn btn-secondary float-end ms-3">Cancel</a>
        <button type="submit" name="delete" class="btn btn-danger float-end ms-3">Delete</button>
    </form>
</div>

<?php include('includes/footer.php') ?>