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
    <title>Search</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="form-data.css?v=1">
</head>

<body>
    <div>
        <header class="container">
            <?php 
                include "header.php";
            ?> 
        </header>
        <main>
            <div id="modal" class="modal">
                <div class="modal-content">
                    <span class="close">&times;</span>
                    <h2>Add New Course</h2>
                    <form action="add-data.php" method="POST">
                        <input type="text" placeholder="course name" required class="input4" name="course"><br>
                        <button type="submit" name="submit" class="input3">Add</button>
                    </form>
                </div>
            </div>
            <div id="modal1" class="modal">
                <div class="modal-content">
                    <span class="close">&times;</span>
                    <h2>Add New State</h2>
                    <form action="add-data.php" method="POST">
                        <input type="text" placeholder="State Name" required class="input4" name="state"><br>
                        <button type="submit" name="submit" class="input3">Add</button>
                    </form>
                </div>
            </div>
            <div id="modal2" class="modal">
                <div class="modal-content">
                    <span class="close">&times;</span>
                    <h2>Add New City</h2>
                    <form action="add-data.php" method="POST">
                        <input type="text" placeholder="City Name" required class="input4" name="city"><br>
                        <button type="submit" name="submit" class="input3">Add</button>
                    </form>
                </div>
            </div>
            <div id="modal3" class="modal">
                <div class="modal-content">
                    <span class="close">&times;</span>
                    <h2>Add New Country</h2>
                    <form action="add-data.php" method="POST">
                        <input type="text" placeholder="Country Name" required class="input4" name="country"><br>
                        <button type="submit" name="submit" class="input3">Add</button>
                    </form>
                </div>
            </div>
            <div id="modal4" class="modal">
                <div class="modal-content">
                    <span class="close">&times;</span>
                    <h2>Add New Category</h2>
                    <form action="add-data.php" method="POST">
                        <input type="text" placeholder="Category Name" required class="input4" name="category"><br>
                        <button type="submit" name="submit" class="input3">Add</button>
                    </form>
                </div>
            </div>


            <div class="table-data">
                <table>
                    <?php
                        include 'config.php';
                        if(isset($_GET['search'])){
                            $search = $_GET['search'];
                        }
                        $limit = 5;
                        if(isset($_GET['page'])){
                            $page = $_GET['page'];
                        }else{
                            $page = 1;
                        }
                        $offset = ($page-1) * $limit;
                        $sql = "SELECT s.student_id, s.student_fname, s.student_lname, c.course_name, 
                        s.student_dob, s.student_phone, s.student_email, s.student_father, s.student_mother, 
                        s.student_phone2, s.student_village, s.student_post, ct.city_name, st.state_name,
                        s.student_pincode, cn.country_name, cat.category_name, s.student_nationalty, g.gender_name,
                        s.student_present_date, i.photo FROM students s
                        INNER JOIN course c
                        ON s.student_course = c.course_id
                        INNER JOIN city ct
                        ON s.student_city = ct.city_id
                        INNER JOIN state st
                        ON s.student_state = st.state_id
                        INNER JOIN country cn
                        ON s.student_country = cn.country_id
                        INNER JOIN category cat
                        ON s.student_category = cat.category_id
                        INNER JOIN gender g
                        ON s.student_gender = g.gender_id
                        INNER JOIN image i
                        ON s.student_id = i.student_id
                        WHERE c.course_name LIKE '%{$search}%'
                        OR s.student_fname LIKE '%{$search}%'
                        OR s.student_lname LIKE '%{$search}%'
                        OR g.gender_name LIKE '%{$search}%'
                        ORDER BY s.student_id DESC LIMIT {$offset}, {$limit}";
                        
                        $result = mysqli_query($conn, $sql) or die("connection felled");
                        
                        
                        if(mysqli_num_rows($result)>0){
                        

                    ?>
                    <thead>
                        <tr>
                            <th class="id">ID</th>
                            <th class="img">IMAGE</th>
                            <th class="name">NAME</th>
                            <th class="class">COURSE</th>
                            <th class="gender">GENDER</th>
                            <th class="mobile">Mobile NO.</th>
                            <th class="action">ACTION</th>
                        </tr>
                    </thead>
                    
                    <tbody>
                        <?php
                            while($row = mysqli_fetch_assoc($result)){
                        ?>
                        
                        <tr>
                            
                            <td class="td1">
                                <?php echo $row['student_id'];?>
                            </td>
                            <td>
                                <img src="<?php echo $row['photo'];?>" alt="student image">
                            </td>
                            <td class="td1">
                                <?php echo $row['student_fname']." ".$row['student_lname'];?>
                            </td>
                            <td class="td1">
                                <?php echo $row['course_name'];?>
                            </td>
                            <td class="td1">
                                <?php echo $row['gender_name'];?>
                            </td>
                            <td class="td1">
                                 <?php echo $row['student_phone'];?>
                            </td>
                            <td>
                                <div>
                                    <a href="record.php?id=<?php echo $row['student_id']; ?>">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="#">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="delete_student.php?sid=<?php echo $row['student_id']; ?>">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                            
                        </tr>
                        <?php }?>
                    </tbody>
                </table>
                <?php
                    
                    }else{
                        echo "<h2> Record Not Found. </h2>";
                    }
                ?>
                           
                <!--pagination-->
                <div class="page">
                    <?php
                        $sql1 = "SELECT * FROM students";
                        $result1 = mysqli_query($conn,$sql1) or die("query failed");
                        if(mysqli_num_rows($result1)>0){
                            $total_records = mysqli_num_rows($result1);
                            $limit = 5;
                            $total_page = ceil($total_records / $limit);
                            echo "<ul>";
                            if($page > 1){
                                echo '<li><a href="index.php?page='.($page - 1 ).'">Prev</a></li>';
                            }
                            for($i = 1; $i <= $total_page; $i++){
                                if($i == $page){
                                    $active = "active";
                                }else{
                                    $active = "";
                                }
                                echo '<li class="'.$active.'"><a href="index.php?page='.$i.'">'.$i.'</a></li>';
                            }
                            if($total_page > $page){
                                echo '<li><a href="index.php?page='.($page + 1 ).'">Next</a></li>';
                            }
                    
                            echo "</ul>";
                        }
                   ?>
                </div>
                <!--/pagination-->
            </div>
            
        </main>
    </div>
    <script type="text/javascript" src="sidebar.js"></script>
</body>

</html>