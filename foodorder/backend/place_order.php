<?php
        include("config.php");
        if(isset($_POST['submit'])){
        $food_id=intval($_POST['food_id']);
        $name=$_POST['Customer_Name'];
        $phone=$_POST['phone'];
        $address=$_POST['address'];
        $quantity=intval($_POST['quantity']);

        $sql_food="SELECT * FROM food WHERE id='$food_id'";
        $result_food=mysqli_query($conn,$sql_food);
        $row=mysqli_fetch_assoc($result_food);
        $food_name=$row['food_name'];
        $price=$row['price'];
        $total=$price*$quantity;

        $insertquery="INSERT INTO orders(food_name,price,total_amount,customer_name,phone,address)VALUES('$food_name','$price','$total','$name','$phone','$address')";

        $res=mysqli_query($conn,$insertquery);

        if($res){
        ?>
        <script>
            alert("Order Placed Successfully");
        </script>
        <?php
        }else{
        ?>
        <script>
            alert("Order Rejected");
        </script>
        <?php
        }
        }
?>