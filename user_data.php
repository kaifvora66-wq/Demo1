<?php
include 'conn.php';

$users="SELECT * FROM user";
$result=mysqli_query($con,$users);

if(mysqli_num_rows($result)>0)
{
    while($row=$result->fetch_assoc())
    {
        $response['error']="200";
        $response['message']= "success";
        $response['user'][]=$row;
    }
}
else
{
    $response['error']="400";
    $response['message']= "Failed";
    $response['user'][]= "";
}
echo json_encode($response);
?>
