<div class="deatil">
    <h1>Student Record</h1>
    <div>
        <form action="search.php" method ="GET">
            <input type="text" name="search">
            <button type="submit">Search</button>
        </form>
    </div>
    <div class="logout">
        <?php
        
            include "config.php";
            
            $admin_id = $_SESSION["admin_id"];
            $sql1 = "SELECT  img FROM admin WHERE admin_id = $admin_id";
            $result1 = mysqli_query($conn, $sql1);
            if(mysqli_num_rows($result1) > 0){
                $row1 = mysqli_fetch_assoc($result1);
                
                echo "<img src= 'images/{$row1['img']}'  alt='' class='img0'>";
                
            }
        ?>


        <span><a href="logout.php">Logout</a></span>
    </div>
</div>

<!--sidebar-->
<div class="course-name">
    <button class="open-btn" onclick="openSidebar()">&#9776;</button>
    <div id="mySidebar" class="sidebar">
        <span class="close-btn" onclick="closeSidebar()">&times;</span>
        <h3>Course</h3>
        <?php
            include "config.php";
            $sql = "SELECT * FROM course";
            $result = mysqli_query($conn,$sql) or die("Queery feled");
            
            if(mysqli_num_rows($result) >0){
                while($row = mysqli_fetch_assoc($result)){
                    echo "
                    <div id='side-icon'>
                        <div class='sidebar-show'><a href='#'>{$row['course_name']}</a></div>
                        
                        
                        <a href='delete_course.php?cid={$row['course_id']}' id='background-none'><i class='fa-solid fa-trash'></i></a>
                        
                    </div>";
                }
            }
        ?>
    </div>

    <div>
        <a href="index.php"><button  class="input2">Home</button></a>
    </div>
    <div>
        <button class="open-modal" data-modal="modal" class="input2">+ Course</button>
    </div>

    <div>
        <button class="open-modal" data-modal="modal1" class="input2">+ State</button>
    </div>
    <div>
        <button class="open-modal" data-modal="modal2" class="input2">+ City</button>
    </div>
    <div>
        <button class="open-modal" data-modal="modal3" class="input2">+ Country</button>
    </div>
    <div>
        <button class="open-modal" data-modal="modal4" class="input2">+Category</button>
    </div>
    <div>
        <a href="add_faculty.php"><button class="input2">+ faculty</button></a>
    </div>
    <div>
        <a href="user.php"><button class="input2">Users</button></a>
    </div>
</div>