<?php
    include "config.php";
    session_start();
    if(!isset($_SESSION["student_role"]) == '1'){
        header("Location: http://localhost/php_project/college_project/ ");
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student-portel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="Css/studentPortel.css?v=5">
</head>

<body>
    <nav id="nave">
        <div class="div"><img src="imges/Clogo.png" alt="" id="nave-image"></div>
        <div class="main">

            <a href="HomePage.html">
                <div><i class="fa-solid fa-house"></i> Home</div>
            </a>
            <a href="#about-us">
                <div>About</div>
            </a>
            <a href="#cours-deatil">
                <div>Cours</div>
            </a>
            <a href="login.html">
                <div>Student</div>
            </a>
            <div>News</div>
            <div>Events</div>
            <div>Alumini</div>
            <div>More Page</div>
            <div>Dropdown</div>
        </div>

    </nav>
    <marquee behavior="" direction="">
        <h2>--Welcome to Student Portel--</h2>
    </marquee>
    <div id="container">
        <div class="student-portel">
            <div class="login-img">
                <?php
                    include "config.php";
                    $student_id = $_SESSION["student_id"];
                    $sql = "SELECT  img,full_name FROM student_user WHERE student_id = $student_id";
                    $result = mysqli_query($conn, $sql);
                    if(mysqli_num_rows($result) > 0){
                        $row = mysqli_fetch_assoc($result);
                        echo "<img src= 'imges/student/{$row['img']}'  alt=''>";
                        echo "<span>{$row['full_name']}</span>";
                    }
                ?>
                
                
            </div>
            <div class="student-portel-data" onclick="showPage('dasboard')">
                <i class="fa-solid fa-house"></i>&nbsp;&nbsp;
                Dashboard
            </div>
            <div class="student-portel-data" onclick="showPage('portel')">
                <i class="fa-solid fa-user"></i>&nbsp;&nbsp;
                My Profile
            </div>
            <div class="student-portel-data" onclick="showPage('portel1')">
                <i class="fa-regular fa-chart-bar"></i>&nbsp;&nbsp;
                Courses
            </div>
            <div class="student-portel-data" onclick="showPage('portel2')">
                <i class="fa-solid fa-clipboard-user"></i>&nbsp;&nbsp;
                Attendance
            </div>
            <div class="student-portel-data">
                <i class="fa-solid fa-square-poll-horizontal"></i>&nbsp;&nbsp;
                Result
            </div>
            <div class="student-portel-data">
                <i class="fa-solid fa-chart-simple"></i>&nbsp;&nbsp;
                Fees Status
            </div>
            <div class="student-portel-data">
                <i class="fa-solid fa-bullhorn"></i>&nbsp;&nbsp;
                Notices Board
            </div>
            <div class="student-portel-data">
                <i class="fa-solid fa-passport"></i>&nbsp;&nbsp;
                Assignment
            </div>
            <div class="student-portel-data">
                <i class="fa-solid fa-lock"></i>&nbsp;&nbsp;
                Chang Password
            </div>
            <a href="student_logout.php">
                <div class="student-portel-data">
                    <i class="fa-solid fa-right-from-bracket"></i>&nbsp;&nbsp;
                    Logout
                </div>
            </a>
        </div>
        <!--dasboard-->
        <div class="dasboard page active">
            <h2>Dasboard</h2>
            <div class="dasboard1">
                <div onclick="showPage('portel2')">
                    <i class="fa-solid fa-clipboard-user"></i>
                    <h4>Attendance</h4>
                    <h1>85%</h1>
                </div>
                <div>
                    <i class="fa-solid fa-square-poll-horizontal"></i>
                    <h4>Current Semester GPA</h4>
                    <h1>3.8</h1>
                </div>
                <div>
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                    <h4>Fee Panding</h4>
                    <h1>25000</h1>
                </div>
                <div>
                    <i class="fa-solid fa-bell"></i>
                    <h4>Notic</h4>
                    <h1>4</h1>
                </div>
                <div>
                    <i class="fa-solid fa-passport"></i>
                    <h4>Assignment</h4>
                    <h1>6</h1>
                </div>
            </div>
            <p class="p">Attendance</p>

            <div class="chart">
                <canvas id="myChart"></canvas>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

            <script>
            const ctx = document.getElementById('myChart');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                    datasets: [{
                        label: 'Attendance %',
                        data: [20, 60, 30, 75, 95, 30],
                        borderColor: 'blue',
                        backgroundColor: 'lightblue',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });
            </script>

        </div>

        <!-- profile-->
        <div class="portel page">
            <h2>My Profile</h2>
            <div class="my-profile">
                <div>
                    <img src="imges/student/<?php echo $row['img']?>" alt="">
                </div>
                <div class="my-data">
                    <p><b>Name: </b>&nbsp;<?php echo $row['full_name']?></p>
                    <p><b>Roll Number: </b>&nbsp;&nbsp;1122407119</p>
                    <p><b>Enrollment No.: </b>&nbsp;&nbsp;KA2L/118407119</p>
                    <p><b>Date Of Birth: </b>&nbsp;&nbsp;08/08/2004</p>
                    <p><b>Email: </b>&nbsp;&nbsp;vishalpatelvp2004@gmail.com</p>
                    <p><b>Phone: </b>&nbsp;+91 - 6391985512</p>
                    <p><b>Address: </b>&nbsp;Sonpurwan, Anei, Varanasi UP 221201</p>
                </div>
            </div>
            <button>Edit</button>
        </div>
        <!-- course-->
        <div class="portel1 page">
            <h2>your Course</h2>
            <div class="subject">
                <p><b>Your Course:</b> </p>
                <p>Bachelor of Computer Applications (BCA)</p>
                <hr>
                <p><b>Course Overview:</b></p>
                <p>
                    BCA ek undergraduate course hai jo computer applications aur IT field mein career banana chahte
                    students ke liye hai.
                    Is course mein aapko programming, software development, aur business communication ki knowledge
                    milegi.
                </p>
                <hr>
                <b>
                    <p>Subjects in BCA:</p>
                    <ul>
                        <li>C Language</li>
                        <li>Mathematics</li>
                        <li>Business Communication</li>
                        <li>Computer Organization</li>
                        <li>Operating System</li>
                    </ul>
                </b>
            </div>

        </div>

        <!-- Attendence-->
        <div class="portel2 page">
            <h2>Attendance</h2>
            <div>
                <h1>Attendance</h1>
                <h1>85%</h1>
            </div>
            <div class="chart">
                <canvas id="myChart1"></canvas>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

            <script>
                const ctx1 = document.getElementById('myChart1');

                new Chart(ctx1, {
                    type: 'bar',
                    data: {
                        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                        datasets: [{
                            label: 'Attendance %',
                            data: [20, 60, 30, 75, 95, 30],
                            borderColor: 'blue',
                            backgroundColor: 'lightblue',
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100
                            }
                        }
                    }
                });
            </script>


        </div>
        <script>
            function showPage(className){
    document.querySelectorAll('.page').forEach(div => {
        div.classList.remove('active');
    });

    document.querySelector('.'+className).classList.add('active');
}
        </script>
    </div>

</body>
</body>

</html>