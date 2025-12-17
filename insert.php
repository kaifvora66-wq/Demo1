<?php
    include "conn.php";
    
    $name = $_POST['name'];
    $exam = $_POST['exam'];
    $enroll =   $_POST['enroll'];
    $password = $_POST['password'];

    $select="SELECT * FROM `user` WHERE `enroll`='$enroll'";
    $query= mysqli_query($con,$select);

    if(mysqli_num_rows($query)>0)
    {
        $response['error']="600";
        $response['message']="User already Exists";
    }
    else
    {
        $insertquery="INSERT INTO `user` (`name`,`exam`,`enroll`,`password`) VALUES ('$name','$exam','$enroll','$password')";
        $result= mysqli_query($con,$insertquery);
        if($result)
        {
            $response['error']="200";
            $response['message']="Registration Successfully Completed";
        }
        else
        {
            $response['error']="400";
            $response['message']="Registration Failed....";
        }
    }

    echo json_encode($response);
?>