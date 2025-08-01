<?php
$name = $_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];
$confirmpassword=$_POST['confirmpassword'];

$conn=new mysqli('localhost','root','','test');
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}else{
    $stmt=$conn->prepare("insert into registration(name, email, password, confirmpassword)values(?, ?, ?, ?)");
    $stmt->bind_param("ssss",$name, $email, $password, $confirmpassword);
    $stmt->execute();
    echo "registration Successfully....";
    $stmt->close();
    $stmt->close();
}
?>