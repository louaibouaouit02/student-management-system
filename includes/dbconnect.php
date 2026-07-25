<?php 
    $php_connection = mysqli_connect('localhost', 'root', '', 'crud_operations');
    
    if (!$php_connection) {
        die("Connection failed: " . mysqli_connect_error());
    }
?>