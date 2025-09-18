<?php
    include "config.php";
    $cid = $_GET['cid'];
    $sql = "DELETE FROM course WHERE course_id = $cid";
    $result = mysqli_query($conn, $sql);

    header("Location: http://localhost/php_project/college_project/admin/index.php");
    mysqli_close($conn);
?>