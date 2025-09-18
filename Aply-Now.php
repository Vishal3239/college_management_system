<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>apply</title>
    <link rel="stylesheet" href="Css/apply.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <nav id="nave">
        <div class="div"><img src="imges/Clogo.png" alt="" id="nave-image" ></div>
        <div class="main">

            <a href="index.php">
                <div><i class="fa-solid fa-house"></i> Home</div>
            </a>
            <a href="#about-us">
                <div>About</div>
            </a>
            <a href="#cours-deatil">
                <div>Cours</div>
            </a>
            <a href="login.php">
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
        <h3>--Welcome to Application Form--</h3>
    </marquee>
    <div id="outer">
        <div class="container">
            <div class="h1-p1">
                <h1>Application Form</h1>
                <p>Apply for admission at simple collage</p>
            </div>
            <form action="admin/save-form-data.php" method="POST" enctype="multipart/form-data">
                <!--Personal Detail-->
                <div id="personal">
                    <fieldset>
                        <legend>Personal Information</legend>
                        <div id="input">
                            <div class="input">
                                <label for="fname">First Name</label> <br>
                                <input type="text" placeholder="First Name" id="fname" name="fname" class="personal-info-input" required>
                            </div>
                            <div class="input" id="input2">
                                <label for="lname">Lirst Name</label> <br>
                                <input type="text" placeholder="First Name" id="lname" name="lname" class="personal-info-input" required>
                            </div>
                            <div class="input" id="input2">
                                <label for="gender">Gender</label><br>
                                <select name="gender" id="gender">
                                <?php
                                    echo "<option> select </option>"; 
                                    include "config.php";
                                    $sql = "SELECT * FROM gender";
                                    $result = mysqli_query($conn, $sql);
                                    if(mysqli_num_rows($result) > 0){
                                        while($row = mysqli_fetch_assoc($result)){
                                            
                                            echo "<option value='{$row['gender_id']}'>{$row['gender_name']}</option>";
                                            
                                        }
                                    }
                                ?>
                                </select>
                            </div>
                        </div>

                        <div id="input">
                            <div class="input">
                                <label for="father-name">Father Name</label> <br>
                                <input type="text" placeholder="Father Name" name="father_name" id="father-name"
                                class="personal-info-input" required>
                            </div>
                            <div class="input" id="input2">
                                <label for="mname">Mother Name</label> <br>
                                <input type="text" placeholder="Mother Name" name="mother_name" id="mname" class="personal-info-input" required>
                            </div>
                            <div class="input" id="input2">
                                <label for="dob">Date Of Birth</label><br>
                                <input type="date" id="dob" name="dob" class="personal-info-input" required>
                            </div>
                        </div>

                        <div id="input">
                            <div class="input">
                                <label for="contact"> Contact Number</label><br>
                                <input type="tel" placeholder="Contact Number" name="phone_number" id="contact" class="personal-info-input" required>
                            </div>
                            <div class="input" id="input2">
                                <label for="email">Email Address</label><br>
                                <input type="email" placeholder="Email" id="email" name="email_id" class="personal-info-input" required>
                            </div>
                            <div class="input" id="input2">
                                <label for="contact1"> Alternate Number</label><br>
                                <input type="tel" placeholder="Alternate Number" name="phone_number2" id="contact1"
                                class="personal-info-input" required>
                            </div>
                        </div>
                    </fieldset>
                </div>
                <!--Address Deatail-->
                <div id="personal">
                    <fieldset>
                        <legend>Address Detail</legend>
                        <div id="input">
                            <div class="input">
                                <label for="address">Village</label><br>
                                <input type="text" placeholder="Street Address" name="village" id="address"
                                class="personal-info-input" required>
                            </div>
                            <div class="input">
                                <label for="address">Post</label><br>
                                <input type="text" placeholder="Street Address" name="post" id="address"
                                class="personal-info-input" required>
                            </div>

                            <div class="input" id="input2">
                                <label for="city">City</label><br>
                                <select name="city" id="city">
                                <?php
                                    echo "<option> select </option>"; 
                                    $sql = "SELECT * FROM city";
                                    $result = mysqli_query($conn, $sql);
                                    if(mysqli_num_rows($result) > 0){
                                        while($row = mysqli_fetch_assoc($result)){
                                            
                                            echo "<option value='{$row['city_id']}'>{$row['city_name']}</option>";
                                            
                                        }
                                    }
                                ?>
                                </select>
                            </div>

                            <div class="input" id="input2">
                                <label for="state">State</label><br>
                                <select name="state" id="state">
                                    <?php
                                    echo "<option> select </option>"; 
                                    $sql = "SELECT * FROM state";
                                    $result = mysqli_query($conn, $sql);
                                    if(mysqli_num_rows($result) > 0){
                                        while($row = mysqli_fetch_assoc($result)){
                                            
                                            echo "<option value='{$row['state_id']}'>{$row['state_name']}</option>";
                                            
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div id="input">
                            <div class="input">
                                <label for="pin">Pin Code</label><br>
                                <input type="text" placeholder="PIN Code" id="pin" name="pincode" class="personal-info-input" required>
                            </div>

                            <div class="input" id="input2">
                                <label for="Country">Country</label><br>
                                <select name="country" id="country">
                                    <?php
                                    echo "<option> select </option>"; 
                                    $sql = "SELECT * FROM country";
                                    $result = mysqli_query($conn, $sql);
                                    if(mysqli_num_rows($result) > 0){
                                        while($row = mysqli_fetch_assoc($result)){
                                            
                                            echo "<option value='{$row['country_id']}'>{$row['country_name']}</option>";
                                            
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="input" id="input2">
                                <label for="category">Category</label><br>
                                <select name="category" id="category">
                                    <?php
                                    echo "<option> select </option>"; 
                                    $sql = "SELECT * FROM category";
                                    $result = mysqli_query($conn, $sql);
                                    if(mysqli_num_rows($result) > 0){
                                        while($row = mysqli_fetch_assoc($result)){
                                            
                                            echo "<option value='{$row['category_id']}'>{$row['category_name']}</option>";
                                            
                                        }
                                    }
                                    ?>
                                </select>
                                    
                                </select>
                            </div>

                            <div class="input" id="input2">
                                <label for="national">Nationalty</label><br>
                                <input type="text" placeholder="" id="national" name="nationalty" class="personal-info-input" required>
                            </div>
                        </div>

                    </fieldset>
                </div>
                <!--course section-->
                <div id="personal">
                    <fieldset>
                        <legend>Course Selection</legend>
                        <div id="input">
                            <div class="input">
                                <label for="course">Course</label><br>
                                <select name="course" id="course">
                                    <option >Select Program</option>
                                    <?php
                                    echo "<option> select </option>"; 
                                    $sql = "SELECT * FROM course";
                                    $result = mysqli_query($conn, $sql);
                                    if(mysqli_num_rows($result) > 0){
                                        while($row = mysqli_fetch_assoc($result)){
                                            
                                            echo "<option value='{$row['course_id']}'>{$row['course_name']}</option>";
                                            
                                        }
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="input" id="input2">
                                <label for="present">Present Date</label><br>
                                <input type="date" placeholder="start date" id="present" name="pre_date" class="personal-info-input" required>
                            </div>

                           
                        </div>
                    </fieldset>
                </div>
                <!--academic detial-->
                <div id="personal">
                    <fieldset>
                        <legend>Academic Detial</legend>
                        <h4>---High School Deatils---</h4>
                        <div id="input">
                            <div class="input">
                                <label for="h-name">Name</label><br>
                                <input type="text" id="h-name" name="name" required>
                            </div>
                            <div class="input">
                                <label for="ins-name"> Institute Name</label><br>
                                <input type="text" id="ins-name" name="insti_name" required>
                            </div>
                            <div class="input">
                                <label for="bord-name">Bord</label><br>
                                <input type="text" id="bord-nsme" name="board" required>
                            </div>
                            <div class="input">
                                <label for="total">Total Marsks</label><br>
                                <input type="text" id="total" class="marks" name="total_marsk" required>
                            </div>
                            <div class="input">
                                <label for="gain">Obtained</label><br>
                                <input type="text" id="gain" class="marks" name="obtained_marsk" required>
                            </div>
                            <div class="input">
                                <label for="per">Percentage</label><br>
                                <input type="text" id="per" class="marks"name="percentage" required>
                            </div>
                        </div>

                        <h4>---Intermediate Deatils---</h4>
                        <div id="input">
                            <div class="input">
                                <label for="in-name">Name</label><br>
                                <input type="text" id="in-name" name="name1" required>
                            </div>
                            <div class="input">
                                <label for="ins-name"> Institute Name</label><br>
                                <input type="text" id="ins-name" name="insti_name1" required>
                            </div>
                            <div class="input">
                                <label for="bord-name">Bord</label><br>
                                <input type="text" id="bord-nsme" name="board1" required>
                            </div>
                            <div class="input">
                                <label for="total">Total Marsks</label><br>
                                <input type="text" id="total" class="marks" name="total_marsk1" required>
                            </div>
                            <div class="input">
                                <label for="gain">Obtained</label><br>
                                <input type="text" id="gain" class="marks" name="obtained_marsk1" required>
                            </div>
                            <div class="input">
                                <label for="per">Percentage</label><br>
                                <input type="text" id="per" class="marks" name="percentage1" required>
                            </div>
                        </div>

                        <h4>---Graduation Deatils---</h4>
                        <div id="input">
                            <div class="input">
                                <label for="in-name">Name</label><br>
                                <input type="text" id="in-name" name="name2" required>
                            </div>
                            <div class="input">
                                <label for="ins-name"> Institute Name</label><br>
                                <input type="text" id="ins-name" name="insti_name2" required>
                            </div>
                            <div class="input">
                                <label for="bord-name">Bord</label><br>
                                <input type="text" id="bord-nsme" name="board2" required>
                            </div>
                            <div class="input">
                                <label for="total">Total Marsks</label><br>
                                <input type="text" id="total" class="marks" name="total_marsk2" required>
                            </div>
                            <div class="input">
                                <label for="gain">Obtained</label><br>
                                <input type="text" id="gain" class="marks" name="obtained_marsk2" required>
                            </div>
                            <div class="input">
                                <label for="per">Percentage</label><br>
                                <input type="text" id="per" class="marks" name="percentage2" required>
                            </div>
                        </div>
                        <!--uplod file-->
                        <h4>---Upload Document--</h4>
                        <div class="upload">
                            <div>
                                <label for="docfile">Photo</label><br>
                                <input type="file" name="photo" id="docfile" required>
                            </div>
                            <div>
                                <label for="docfile">Sign</label><br>
                                <input type="file" name="sign" id="docfile" required>
                            </div>
                            <div>
                                <label for="docfile">10th</label><br>
                                <input type="file" name="ten" id="docfile" required><br>
                            </div>
                        </div><br>
                        <div class="upload1">    
                            <div>
                                <label for="docfile">12th</label><br>
                                <input type="file" name="inter" id="docfile" required>
                            </div>
                            <div>
                                <label for="docfile">Gaduation</label><br>
                                <input type="file" name="gadu" id="docfile" required>
                            </div>
                            <div>
                                <label for="docfile">Id</label><br>
                                <input type="file" name="id" id="id" required>
                            </div>
                        </div>
                    </fieldset>
                </div>


                <div>
                    <input type="checkbox" id="check" required>
                    <label for="check" class="check"> I agree to the term and conditions</label>
                </div>
                <div class="submit">
                    <button type="submit" class="submit" name="submit1"><h4>Submit Application</h4></button>
                </div>
            </form>
        </div>
        <div id="lower">
            <div class="lower1"><img src="imges/table.png" alt=""></div>
            <div class="lower2"><img src="imges/notbook.png" alt=""></div>
        </div>
    </div>
</body>

</html>