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
    <title>Add Faculty</title>
    <link rel="stylesheet" href="user.css?v=2">
</head>

<body>
    <a href="index.php">
        <div class="back">Back</div>
    </a>
    <div class="main-container">
        
        <div class="user-container">
            <h2>Add Faculty</h2>
            <form action="save_faculty.php" method="POST" enctype="multipart/form-data">
                <label for="fname">Full Name</label>
                <input type="text" name="full_name" id="fname" placeholder="Full Name" required><br>
                
                <label for="role">Role</label>
                <select name="role" id="role">
                    <option value="1">Professor</option>
                    <option value="2">Associate Professor</option>
                    <option value="3">Assistant Professor</option>
                </select><br>
                <label for="about">About</label>
                <textarea name="about" id="about" placeholder="About Teacher"></textarea><br>
                <label for="img">Image</label>
                <input type="file" id="img" name="img" required><br>
                <button type="submit" name="submit" value="Save" required>ADD</button>
            </form>
        </div>
    </div>
</body>