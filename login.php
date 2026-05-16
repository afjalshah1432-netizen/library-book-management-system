<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>library book management system</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            Library
        </div>
        <div class="navdiv">
            <a href="home.php">home</a>
            <a href="register.php">register</a>
            <a href="login.php">login</a>
            <a href="dashboard.php">dashboard</a>
            <a href="portal.php">portal</a>
        </div>
    </nav>
    <div class="login-back">
        <h1>welcome to library books management system login</h1>
    </div>
    <div class="login-container1">
        <div class="login-content1">
            <img src="login.jpg" alt="">
            <p>The login module of the Library Book Management System plays a crucial role in providing secure and personalized access to the library’s digital services. Once a user has successfully completed the registration process, they can log in using their unique credentials such as username or ID and password. The login system verifies the identity of the user and ensures that only authorized members like students, faculty, and librarians can access the features of the application. Through this secure login, students can check the availability of books, issue or return them, and monitor their borrowing history, while faculty members can access reference materials and manage their issued books. For librarians, logging in unlocks administrative features such as catalog management, issuing and returning approvals, fine calculation, and report generation. By restricting access to registered users only, the login feature not only protects sensitive data but also maintains the integrity and security of the library database. It ensures accountability by linking every activity—whether it is issuing a book, returning it, or reserving it—to a verified user account. Overall, the login module acts as the entry point to the system, safeguarding the platform while offering users a convenient way to manage their library interactions efficiently.
            </p>
        </div>
    </div>
    <div class="login-container2">
        <div class="login-form-content">
            <img src="login1.jpg" alt="">
        <form action="login.php" class="login-form" method="post">
            <h1>login</h1>
            <div id="errMsg" style="color:red;"></div>
            <label for="email">email</label>
           <input type="text" name="email" id="email" placeholder="email" onkeyup="validateEmail()"/>
            <label for="password">password</label>
            <input type="password" name="password" id="password" placeholder="password" onkeyup="validatePassword()"/>
             <input type="submit" value="submit" name="submit" id="submit"/>
             <div class="login-link">don't have account please <a href="register.php">register</a></div>
        </form>
        </div>
        
    </div>




    <footer class="footer">
    <div class="footer-container">
        <div class="footer-left">
            <h2>Library Management System</h2>
            <p>Making knowledge accessible anytime, anywhere.</p>
        </div>
        <div class="footer-links">
            <a href="home.php">Home</a>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="portal.php">Portal</a>
        </div>
        <div class="footer-right">
            <p>&copy; <?php echo date("Y"); ?> Library System. All Rights Reserved.</p>
        </div>
    </div>
</footer>
</body>
</html>

<?php

session_start();

$con = mysqli_connect("localhost","root","","wfs_project");
if(isset($_POST["submit"])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $q = "SELECT * FROM students1 WHERE email='{$email}' AND password='{$password}'";
    $q1 = mysqli_query($con, $q);

    if(mysqli_num_rows($q1) > 0){
        
        $r = mysqli_fetch_assoc($q1);

        $_SESSION['name']    = $r['name'];
        $_SESSION['email']   = $r['email'];
        $_SESSION['city']    = $r['city'];
        $_SESSION['address'] = $r['address'];
        $_SESSION['phoneno'] = $r['phoneno'];
        $_SESSION['role']    = $r['role'];

        header("Location: home.php");
        exit;
    } else {
        echo "<script>alert('Invalid email or password!');</script>";
    }
}
?>
