<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>admin Page</title>
</head>
<body>
    
    <div class="main">
        <form action="<?php $_SERVER['PHP_SELF']; ?>" method ="POST">
            <h2>Admin Login</h2>
            <div class="Text">
                
                <input type="text" name="username" id="text" required placeholder="Username">
                 <hr>
            </div>
            <div class="Text" id="password">
                
                <input type="password" name="password" id="text" required placeholder="Password">
                 <hr>
            </div>
             <div class="Text" id="password">
                <input type="checkbox" name="Yes" id="text" required>
                <label for="text" class="Username">Remember me</label>
            </div>
            <div class="submit">
                <button type="submit" class="login" name="login">Login</button>
            </div>
            <footer>
                <div class="icon"><i class="fa-brands fa-instagram" id="instgram"></i></div>
                <div class="icon"><i class="fa-brands fa-github" id="instgram"></i></div>
                <div class="icon"><i class="fa-brands fa-linkedin" id="instgram"></i></div>
                <div class="icon"><i class="fa-brands fa-square-x-twitter" id="instgram"></i></div>
            </footer>
        </form>  
    </div>
    <?php
            if(isset($_POST['login'])){
                include 'config.php';
                $username = mysqli_real_escape_string($conn, $_POST['username']);
                $password = md5($_POST['password']);
                $sql = "SELECT admin_id, username, role FROM admin WHERE username = '{$username}' AND password = '{$password}' ";
                $result = mysqli_query($conn, $sql) or die("query feld");
                                
                if(mysqli_num_rows($result) > 0){
                    
                    session_start();
                    $row = mysqli_fetch_assoc($result);
                    
                                        
                    $_SESSION["username"] = $row['username'];
                    $_SESSION["admin_id"] = $row['admin_id'];
                    $_SESSION["role"] = $row['role'];                    
                    header("Location: http://localhost/php_project/college_project/admin/");
                    exit;
                                    
                }else{
                    echo '<div class="alert">Username and Password not Matched !</div>';
                }
                                
            }
                         
        ?>
</body>
</html>