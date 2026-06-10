<?php
include("../backend/config.php");
$id=$_GET['id'];
$sql="SELECT * FROM food WHERE id='$id'";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$food_name=$row['food_name'];
$price=$row['price'];
echo"<h3>$food_name</h3>";
echo"<p>$price</p>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section class="order-section">
    <div class="order-container">
    <h2>Fill Your Details</h2>
    <form action="../backend/place_order.php"method="POST">
       <input type="hidden" name="food_id"value="<?php echo $id; ?>">
        <input type="number"name="quantity"placeholder="Enter Quantity"min="1"required>
        <input type="text" name="Customer_Name"placeholder="Your Name"required>
        <br>
        <input type="text" name="phone"placeholder="Phone"required>
        <br>
        <textarea name="address"placeholder="Address"required></textarea>
        
        <button type="submit" name="submit">Confirm Order</button>
    </form>   
    </div> 
    </section>  
</body>
</html>