<?php
    include 'connection.php';
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $name=$_POST['name'];
        $gender=$_POST['gender'];
        $address=$_POST['address'];
        $email=$_POST['email'];
        $insert="INSERT INTO tbl_student (name,gender,address,email) 
        VALUES ('$name','$gender','$address','$email')";
        $ex=mysqli_query($conn,$insert);
        if($ex){
            echo 'success';
        }
    }