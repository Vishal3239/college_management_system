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
    <title>Students</title>
    <link rel="stylesheet" href="form-data.css?v=6">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <h2 class="h2">Number Of Admin Users</h2>
    
    <div class="noOfStudent">
        <div class="number">
            <a href="index.php">
                <div class="add_user1">
                    Back
                </div>
            </a>
            <a href="add-user.php">
                <div class="add_user">
                    + Add User
                </div>
            </a>
        </div>
        <table>
            <thead>
                <tr>
                    <th class="cl">S.No.</th>
                    <th class="img">IMAGE</th>
                    <th class="name1">Full Name</th>
                    <th class="board">User Name</th>
                    <th class="cl">ACTION</th>

                </tr>
            </thead>
            <tbody>
                <?php
                    include "config.php";
                    $sql = "SELECT * FROM admin";
                    $result = mysqli_query($conn, $sql);
                    if(mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){
                ?>
                <tr>
                    <td class="td1"><?php echo $row['admin_id']; ?></td>
                    <td class="td1">
                        <img src="<?php echo "images/".$row['img'];?>" alt="">
                    </td>
                    <td class="td1"><?php echo $row['fname']." ".$row['lname'];?></td>
                    <td class="td1"><?php echo $row['username']; ?></td>
                    <td>
                        <div>
                            <a href="user_delet.php?id=<?php echo $row['admin_id']; ?>">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                
                <?php
                    }
                    }
                ?>
            </tbody>
        </table>
    </div>
</body>

</html>