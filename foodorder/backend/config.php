<?php
$username='root';
$password="";
$server='localhost';
$db="foodorder";

$conn=mysqli_connect($server,$username,$password,$db);
if($conn){
    ?>
    <script>
        alert('connection successful');
    </script>
    <?php
}
else{
    die("Connection failed".mysqli_connect_server());
}
?>