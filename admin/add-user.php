<?php
    include "config.php";
    session_start();
    if(!isset($_SESSION["role"]) == '1'){
        header("Location: http://localhost/php_project/college_project/ ");
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>add user</title>
    <link rel="stylesheet" href="user.css?v=1">
</head>

<body>
    <a href="user.php">
        <div class="back">Back</div>
    </a>
    <div class="main-container">
        
        <div class="user-container">
            <h2>Add User</h2>
            <form action="save-user.php" method="POST" enctype="multipart/form-data">
                <label for="fname">First Name</label>
                <input type="text" name="fname" id="fname" placeholder="First Name" required><br>
                <label for="lname">Lirst Name</label>
                <input type="text" name="lname" id="lname" placeholder="Lirst Name" required><br>
                <label for="username">User Name</label>
                <input type="text" name="username" id="username" placeholder="User Name" required><br>
                <label for="Password">Password</label>
                <input type="text" name="password" id="lname" placeholder="Password" required><br>
                <label for="role">Role</label>
                <select name="role" id="role">
                    <option value="1">Admin</option>
                </select><br>
                <label for="img">Image</label>
                <input type="file" id="img" name="img" required><br>
                <button type="submit" name="submit" value="Save" required>ADD</button>
            </form>
        </div>
    </div>
</body>