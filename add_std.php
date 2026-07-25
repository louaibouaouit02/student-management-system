<?php include('includes/header.php') ?>
<?php include('includes/dbconnect.php') ?>

<?php
if (isset($_POST['done'])) {
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $age = trim($_POST['age']);

    if (empty($_POST['fname']) || empty($_POST['lname']) || empty($_POST['age'])) {
        $error = 'Fill the empty fields';
    } elseif (!ctype_alpha(str_replace(" ","",$fname)) || !ctype_alpha(str_replace(" ","",$lname))) {
        $error = 'Enter a valid first name and last name';
    } else {
        // search of redendensy
        $query = "SELECT * FROM `students` WHERE f_name = '$fname' AND l_name = '$lname' AND age = $age";
        $result = mysqli_query($php_connection, $query);

        if (mysqli_num_rows($result) > 0) {
            $error = 'Student already existe. ';
        } else {
            // add student
            $query = "INSERT INTO `students` (f_name, l_name, age) VALUE ('$fname', '$lname','$age') ";

            $result = mysqli_query($php_connection, $query);

            if (!$result) {
                die("Query failed: " . mysqli_error($php_connection));
            } else {
                header("Location: index.php?add_std_msg=Student has been added successfully");
                exit();
            }
        }
    }
    // display the alert if there is an error
    if (isset($error)) {
?>
        <div class="container d-flex align-items-center justify-content-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
                <symbol id="exclamation-triangle-fill" viewBox="0 0 16 16">
                    <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z" />
                </symbol>
            </svg>
            <div class="alert-box d-flex align-items-center justify-content-center">
                <svg class="" role="img" aria-label="Danger:">
                    <use xlink:href="#exclamation-triangle-fill" />
                </svg>
                <?php echo $error ?>
            </div>
        </div>
<?php
    }
}
?>

<div class="container">
    <form action="add_std.php" method="post">
        <div class="m-3">
            <label for="fname" class="form-label ">First name</label>
            <input type="text" class="form-control" id="fname" name="fname" required>
        </div>
        <div class="m-3">
            <label for="lname" class="form-label">Last name</label>
            <input type="text" class="form-control" id="lname" name="lname" required>
        </div>
        <div class="m-3">
            <label for="age" class="form-label">Age</label>
            <input type="number" class="form-control" id="age" name="age" min="18" max="50" required>
        </div>
        <a href="index.php" class="btn btn-secondary float-end ms-3">Cancel</a>
        <button type="submit" name="done" class="btn btn-primary float-end">Done!</button>
    </form>
</div>

<?php include('includes/footer.php') ?>