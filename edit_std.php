<?php include('includes/header.php') ?>
<?php include('includes/dbconnect.php') ?>

<?php
if (isset($_POST['done'])) {
    $id = $_POST['id'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $age = $_POST['age'];

    $query = "UPDATE `students` SET f_name ='$fname',l_name = '$lname', age ='$age' WHERE id = $id";

    $result = mysqli_query($php_connection, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($php_connection));
    }
    header("Location: index.php?update_msg=Student updated successfully");
    exit();
}
// get the id that send from the index page to use it for geting the student info
$id = $_GET['id'];
$query = "SELECT * FROM `students` WHERE id = $id";
$result = mysqli_query($php_connection, $query);
if (!$result) {
    die("Query failed: " . mysqli_error($php_connection));
}
// change the prisenation of the result from the query to use it  
$row = mysqli_fetch_assoc($result);

?>
<div class="container">
    <!-- a form to change the data -->
    <form action="edit_std.php" method="post">
        <div class="m-3">
            <label for="fname" class="form-label ">First name</label>
            <input type="text" class="form-control" id="fname" name="fname" value="<?php echo $row['f_name']; ?> " required>
        </div>
        <div class="m-3">
            <label for="lname" class="form-label">Last name</label>
            <input type="text" class="form-control" id="lname" name="lname" value="<?php echo $row['l_name']; ?>" required>
        </div>
        <div class="m-3">
            <label for="age" class="form-label">Age</label>
            <input type="number" class="form-control" id="age" name="age" value="<?php echo $row['age']; ?>" max="50" min="18" required>
        </div>
        <!-- important so you can get the id when hit done! -->
        <input type="hidden" name="id" value="<?php echo $id ?>">
        <a href="index.php" class="btn btn-secondary float-end ms-3">Cancel</a>
        <button type="submit" name="done" class="btn btn-primary float-end ms-3">Done!</button>
    </form>
</div>

<?php include('includes/footer.php') ?>