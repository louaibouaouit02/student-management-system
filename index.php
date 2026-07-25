<?php
include('includes/header.php');
include('includes/dbconnect.php');
?>

<?php
//retrive all the student to display them 
$query = 'SELECT * FROM `students`';
$result = mysqli_query($php_connection, $query);
if (!$result) {
    die("Query failed: " . mysqli_error($php_connection));
}

if (mysqli_num_rows($result) > 0) {
?>

    <div class="container-fluid d-flex flex-column ">
        <table class="table table-striped table-bordered mt-3">
            <thead class="table-primary">
                <tr>
                    <th>First name</th>
                    <th>Last name</th>
                    <th>Age</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // print all the data of the students + the edit / delete button   
                while ($row = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <td><?php echo $row['f_name'] ?></td>
                        <td><?php echo $row['l_name'] ?></td>
                        <td><?php echo $row['age'] ?></td>
                        <td>
                            <a href="edit_std.php?id=<?php echo $row['id'] ?>" class="btn btn-primary">Edit</a>
                            <a href="delete_std.php?id=<?php echo $row['id'] ?>" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>

                <?php
                }
                // inform the visiter that the database is empty
            } else {
                ?>
                <div class="container-sm d-flex justify-content-center p-2">
                    <div class="card text-bg-danger mb-3 " style='max-width: 25rem;'>
                        <div class="card-header">No students found</div>
                        <div class="card-body">
                            <p class="card-text">Click <strong>"Add student"</strong> to create your first record</p>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>
            </tbody>
        </table>
        <a href="add_std.php" class="add_student">Add Student</a>
    </div>



    <?php include('includes/footer.php') ?>