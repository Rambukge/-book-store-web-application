<?php
if(isset($_POST['submit'])){
    $username =$_POST['username'];
    $email =$_POST['email'];
    $password =$_POST['password'];
    $confirm =$_POST['confirm'];


    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbname = 'shop_db';

    $conn = mysqli_connect($host,$user,$pass,$dbname);

    $sql = "INSERT INTO regis(username,email,password,confirm) VALUES('$username','$email','$password','$confirm')";
    mysqli_query($conn,$sql);
    echo "Data inserted successfully";

}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel="stylesheet" href="styles.css">
    <script src="script.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <div class="navbar-1">
        <nav class="navbar">
            <a href="index.html">Home</a>
            <a href="products.html">Products</a>
            <a href="about.html">About</a>
            <a href="contact.html">Contact Me</a>
            <a href="login.html">Login</a>
        </nav>
    </div>

    <div class="content">
        <h1>Create Account</h1>
        <p>Please fill in the form below to create an account.</p>
    </div>

    <main>
        <div class="create-account-container">
            <form id="create-account-form" action="#" method="POST">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
                <span id="username-error" class="error-message"></span>
                
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                <span id="email-error" class="error-message"></span>
                
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                
                <label for="confirm">Confirm Password:</label>
                <input type="password" id="confirm" name="confirm" required>
                <span id="password-error" class="error-message"></span>
                
                <button type="submit" name="submit">Create Account</button>
            </form>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-section about">
                <h3>About Us</h3>
                <p>We are a small, independent bookshop dedicated to providing a wide range of books to our community. Our mission is to foster a love of reading and learning in people of all ages.</p>
            </div>
            <div class="footer-section contact">
                <h3>Contact Us</h3>
                <a href="mailto:nethmirambukge@gmail.com"><p>Email:nethmirambukge@gmail.com</p></a>
                <p>Phone: (123) 456-7890</p>
                <p>Address: 123 Book St, Matara City</p>
            </div>
            <div class="footer-section links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="login.html">Login</a></li>
                    <li><a href="contact.html">Contact</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="products.html">Products</a></li>
                </ul>
            </div>
            <div class="footer-section social">
                <h3>Follow Us</h3>
                <a href="https://www.facebook.com" target="_blank"><i class="fab fa-facebook"></i></a>
                <a href="https://www.twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                <a href="https://www.instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Bookshop. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>