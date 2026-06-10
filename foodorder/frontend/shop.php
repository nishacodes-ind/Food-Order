<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food-Order</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>  
    <header>
        <div class="navbar">
            <div class="image border">
                <img src="assets/logoquickeats.jpg">
            </div>
            
            <div class="search">
                    <select class="select-all">
                        <option value="All">All</option>
                        <option value="Veg">Veg</option>
                        <option value="Non-veg">Non-veg</option>
                    </select>
                    <input type="text" placeholder="Search Food">
                    <div class="search-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
            </div>
                    <div class="nav-ops">
                        <p class="border">HOME</p>
                        <P class="border">MENU</P>
                        <P class="border">CONTACT</P>
                        <P class="border">ABOUT</P>
                    </div>
               
            
        </div>
    </header>
    <div class="content">
        <img src="assets/bgfood.jpg">
        <div class="msg">
            <h1>WELCOME TO QUICKEATS</h1>
            <p>Delicious food delivered to your door in minutes.
               <a id="exploreBtn">Click here to explore</a>
            </p>  
        </div>
    </div>
    <div class="shop-section" id="shopping" >
        <div class="box">
            <h2>Ice-Cream</h2>
            <img src="assets/ice-cream.jpeg">
            <a href="order.php?id=1">Order Now</a>
        </div>
        <div class="box">
            <h2>Burger</h2>
            <img src="assets/burger.jpg">
            <a href="order.php?id=2">Order Now</a>
        </div>
        <div class="box">
            <h2>Pasta</h2>
            <img src="assets/pasta.jpg">
            <a href="order.php?id=3">Order Now</a>
        </div>
        <div class="box">
            <h2>Biryani</h2>
            <img src="assets/Biryani.jpg">
            <a href="order.php?id=4">Order Now</a>
        </div>
        <div class="box">
            <h2>Sandwich</h2>
            <img src="assets/sandwich.jpg">
            <a href="order.php?id=5">Order Now</a>
        </div>
        <div class="box">
            <h2>Pulao</h2>
            <img src="assets/pulao.jpg">
            <a href="order.php?id=6">Order Now</a>
        </div>
        <div class="box">
            <h2>Spanchi</h2>
            <img src="assets/spanchi.jpg">
            <a href="order.php?id=7">Order Now</a>
        </div>
        <div class="box">
            <h2>Drink</h2>
            <img src="assets/drink.jpg">
            <a href="order.php?id=8">Order Now</a>
        </div>
    </div>
    <footer>
        <div class="list1">
            <ul>
                <p><b>Location</b></p>
                <li>Sikkim</li>
                <li>Rajasthan</li>
                <li>Bihar</li>
                <li>uttrakhand</li>
            </ul>
             <ul>
                <p><b>Quick Lines</b></p>
                <li>Home</li>
                <li>About</li>
                <li>Menu</li>
                <li>Contact</li>
            </ul>
             <ul>
                <p><b>Our Service</b></p>
                <li>Fast Delivery</li>
                <li>24x7 Service</li>
                <li>Easy Payment</li>
            </ul>
             <ul>
                <p><b>Follows</b></p>
                <li>
                    <div class="followicon">
                        <i class="fa-brands fa-instagram"></i>
                        <i class="fa-brands fa-whatsapp"></i>
                        <i class="fa-brands fa-youtube"></i>
                        <i class="fa-brands fa-twitter"></i>
                    </div>
                </li>
            </ul>
        </div>
    </footer>
    <script src="script.js"></script>
</body>
</html>
<?php include("../backend/config.php");?>
