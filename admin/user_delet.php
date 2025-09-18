<?php
    include "config.php";
    $id = $_GET['id'];
    $sql = "DELETE FROM admin WHERE admin_id = $id";
    $result = mysqli_query($conn, $sql);

    header("Location: http://localhost/php_project/college_project/admin/user.php");
    mysqli_close($conn);
?>