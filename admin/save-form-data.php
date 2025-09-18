<?php
    include 'config.php';
    
    if($conn -> connect_error){
        die("connection failed".$conn -> connect_error);
    }

    if(isset($_POST['submit1'])){

        // personal information

        $fname = mysqli_real_escape_string($conn, $_POST['fname']);
        $lname = mysqli_real_escape_string($conn, $_POST['lname']);
        $gender = mysqli_real_escape_string($conn, $_POST['gender']);
        $father_name = mysqli_real_escape_string($conn, $_POST['father_name']);
        $mother_name = mysqli_real_escape_string($conn, $_POST['mother_name']);
        $dob = mysqli_real_escape_string($conn, $_POST['dob']);
        $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);
        $email_id = mysqli_real_escape_string($conn, $_POST['email_id']);
        $phone_number2 = mysqli_real_escape_string($conn, $_POST['phone_number2']);

        //Address Deatail

        $village = mysqli_real_escape_string($conn, $_POST['village']);
        $post = mysqli_real_escape_string($conn, $_POST['post']);
        $city = mysqli_real_escape_string($conn, $_POST['city']);
        $state = mysqli_real_escape_string($conn, $_POST['state']);
        $pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
        $country = mysqli_real_escape_string($conn, $_POST['country']);
        $category = mysqli_real_escape_string($conn, $_POST['category']);
        $nationalty = mysqli_real_escape_string($conn, $_POST['nationalty']);

        //course section

        $course = mysqli_real_escape_string($conn, $_POST['course']);
        $pre_date = mysqli_real_escape_string($conn, $_POST['pre_date']);

        //academic detial
        //---high school--
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $insti_name = mysqli_real_escape_string($conn, $_POST['insti_name']);
        $board = mysqli_real_escape_string($conn, $_POST['board']);
        $total_marsk = mysqli_real_escape_string($conn, $_POST['total_marsk']);
        $obtained_marsk = mysqli_real_escape_string($conn, $_POST['obtained_marsk']);
        $percentage = mysqli_real_escape_string($conn, $_POST['percentage']);

        //---inter--
        $name1 = mysqli_real_escape_string($conn, $_POST['name1']);
        $insti_name1 = mysqli_real_escape_string($conn, $_POST['insti_name1']);
        $board1 = mysqli_real_escape_string($conn, $_POST['board1']);
        $total_marsk1 = mysqli_real_escape_string($conn, $_POST['total_marsk1']);
        $obtained_marsk1 = mysqli_real_escape_string($conn, $_POST['obtained_marsk1']);
        $percentage1 = mysqli_real_escape_string($conn, $_POST['percentage1']);

        //---Graduation---
        $name2 = mysqli_real_escape_string($conn, $_POST['name2']);
        $insti_name2 = mysqli_real_escape_string($conn, $_POST['insti_name2']);
        $board2 = mysqli_real_escape_string($conn, $_POST['board2']);
        $total_marsk2 = mysqli_real_escape_string($conn, $_POST['total_marsk2']);
        $obtained_marsk2 = mysqli_real_escape_string($conn, $_POST['obtained_marsk2']);
        $percentage2 = mysqli_real_escape_string($conn, $_POST['percentage2']);

        

        $sql1 = "INSERT INTO students(
        student_fname, student_lname, student_course, student_dob, student_phone, student_email
        , student_father, student_mother, student_phone2, student_village, student_post, student_city
        , student_state, student_pincode, student_country, student_category, student_nationalty
        , student_gender, student_present_date)
        VALUES ('{$fname}', '{$lname}', '{$course}', '{$dob}', '{$phone_number}', '{$email_id}', '{$father_name}',
        '{$mother_name}', '{$phone_number2}', '{$village}', '{$post}', '{$city}', '{$state}', '{$pincode}', '{$country}', '{$category}',
        '{$nationalty}', '{$gender}', '{$pre_date}')";
        
        

        

        if(mysqli_query($conn , $sql1)){
            // get student_id
            $student_id = mysqli_insert_id($conn);

            $folder = "upload/$student_id/";
            if(!file_exists($folder)){
                mkdir($folder,0777,true);
            }
            // file rule
            $allowed_ext = ['jpg', 'jpeg', 'png'];
            $max_size = 2*1024*1024;
            //file list
            $fields = ['photo','sign', 'ten', 'inter', 'gadu','id'];
            $data = [];
             
            foreach($fields as $field){
                if(isset($_FILES[$field]) && $_FILES[$field]['error'] ==0){
                    $ext = strtolower(pathinfo($_FILES[$field]['name'],PATHINFO_EXTENSION));
                    $size = $_FILES[$field]['size'];

                    if(!in_array($ext, $allowed_ext)){
                        die("Only JPG,JPEG,PNG Alowed for $field");
                    }
                    if($size > $max_size){
                        die("File too large! Max 2MB allow for each $field");
                    }
                
                    $filename = $field.".".$ext;
                    $filepath = $folder.$filename;

                    if(move_uploaded_file($_FILES[$field]['tmp_name'],$filepath)){
                        $data[$field] = $filepath;
                    }else{
                        $data[$field] = NULL;
                    }
                }else{
                    $data[$field] = NULL;
                }

            }
            //save file
            $sql2 = "INSERT INTO highschool(
            student_id, institute_name, board_name, total_marks, obtain_marks, percentage_marks, name)
            VALUES ('$student_id','{$insti_name}', '{$board}', '{$total_marsk}', '{$obtained_marsk}', '{$percentage}', '{$name}')";
            mysqli_query($conn , $sql2);

            $sql3 = "INSERT INTO inter(
            student_id, institute_name1, board_name1, total_marks1, obtained_marks1, percentage_marks1, name1)
            VALUES ('$student_id','{$insti_name1}', '{$board1}', '{$total_marsk1}', '{$obtained_marsk1}', '{$percentage1}', '{$name1}')";
            mysqli_query($conn , $sql3);

            $sql4 = "INSERT INTO graduation(
            student_id, institute_name2, board_name2, total_marks2, obtained_marks2, percentage_marks2, name2)
            VALUES ('$student_id','{$insti_name2}', '{$board2}', '{$total_marsk2}', '{$obtained_marsk2}', '{$percentage2}', '{$name2}')";
            mysqli_query($conn , $sql4);

            $sql5 = "INSERT INTO image(student_id,photo,sign,ten,inter,graduation,id)
            VALUES ('$student_id','{$data['photo']}','{$data['sign']}','{$data['ten']}','{$data['inter']}','{$data['gadu']}','{$data['id']}')";
            mysqli_query($conn, $sql5);
            
            echo "Student $student_id documents upload successfully!";
        }else{
            echo "Error:".mysqli_error($conn);
        }
    }
    

?>