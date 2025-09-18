<?php
    include "config.php";



    $sid = $_GET['sid'];
    $sql = "DELETE FROM students WHERE student_id = $sid;";
    $sql .= "DELETE FROM image WHERE student_id = $sid;";
    $sql .= "DELETE FROM highschool WHERE student_id = $sid;";
    $sql .= "DELETE FROM inter WHERE student_id = $sid;";
    $sql .= "DELETE FROM graduation WHERE student_id = $sid";
    $result = mysqli_multi_query($conn, $sql)or die("queery failed");
    
    $folder_path  = "upload/".$sid;
    if(is_dir($folder_path)){
        deleteFolder($folder_path);
    }

    header("Location: http://localhost/php_project/college_project/admin/index.php");
    mysqli_close($conn);

    function deleteFolder($folder){
        $files = array_diff(scandir($folder),array('.','..'));
        foreach($files as $file){
            $filepath = $folder.DIRECTORY_SEPARATOR.$file;
            if(is_dir($filepath)){
                deleteFolder($filepath);
            }else{
                unlink($filepath);
            }
        }
        return rmdir($folder);
    }
?>