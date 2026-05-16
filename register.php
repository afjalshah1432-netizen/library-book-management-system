<?php
session_start();
$con=mysqli_connect("localhost","root","","wfs_project");
$create="create table if not exists students1(
                                    role varchar(20),
                                    name varchar(20),
                                    email varchar(20) primary key,
                                    password int not null,
                                    city varchar(20),
                                    address varchar(20),
                                    phoneno int)";
mysqli_query($con,$create);
mysqli_query($con,"alter table students1 modify phoneno VARCHAR(15);");


if(isset($_POST["submit"])){
    $role=$_POST["role"];
    $name=$_POST["Name"];
    $email=$_POST["email"];
    $password=$_POST["password"];
    $city=$_POST["city"];
    $address=$_POST["address"];
    $phoneno=$_POST["phoneno"];
    
    $q="insert into students1 values('{$role}',
                                    '{$name}',
                                    '{$email}',
                                    {$password},
                                    '{$city}',
                                    '{$address}',
                                    {$phoneno})";
   $q_exe= mysqli_query($con,$q);
   if($q_exe){
    echo "<script>alert('register sucessfull');</script>";
    header("Location:login.php");
   }
   else{
    echo "<script>alert('register not sucessfull');</script>";
   }

}

?>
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
    <div class="register-back">
        <h1>welcome to library books management system registration</h1>
    </div>
    <div class="register-container1">
        <div class="register-content1">
            <img src="dash.jpg" alt="">
            <p>
                The registration module of the Library Book Management System is designed to provide every user with a unique identity within the library. Through the registration process, students, teachers, and staff members can create their personal accounts by entering basic details such as name, roll number or employee ID, contact information, and login credentials. Once registered, users gain secure access to the system where they can search for books, issue and return materials, check their borrowing history, and receive notifications about due dates or new arrivals. Registration ensures proper record-keeping and prevents unauthorized access to the library database, as only verified members can log in and use the services. It also helps librarians maintain accurate user data, monitor the number of active members, and generate detailed usage reports. By linking each transaction to a registered account, the system brings accountability, transparency, and efficiency in managing library resources. Overall, the registration process acts as the gateway to the entire Library Book Management System, ensuring that every user enjoys a personalized, organized, and secure library experience.
            </p>
        </div>
    </div>
    <div class="register-container2">
        <img src="register.jpg" alt="registerimg">
        <form action="register.php" class="register-form" method="post">
            <h1>registration</h1>
            <div style="color:red" id="para"></div>
            <label for="role">Role</label>
            <input type="text" name="role" id="role" onkeyup="getrole()"/>

            <label for="Name">Name</label>
            <input type="text" name="Name" id="Name" onkeyup="getname()"/>

            <label for="email">Email</label>
            <input type="text" name="email" id="email" onkeyup="getemail()"/>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" onkeyup="getpassword()"/>

            <label for="city">City</label>
            <input type="text" name="city" id="city" onkeyup="getcity()"/>

            <label for="address">Address</label>
            <input type="text" name="address" id="address" onkeyup="getaddress()" />

            <label for="phoneno">Phone Number</label>
            <input type="text" name="phoneno" id="phoneno" onkeyup="getnumber()"/>

            <input type="submit" value="submit" name="submit" id="submit"/>
            <div class="link">already have account please <a href="login.php">login</a></div>
        </form>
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
<script>
let para = document.getElementById("para");

function getrole() {
    let role = document.getElementById("role").value;
    if(role.length==0 || role.length>8 || !isNaN(role)){
        para.innerText="Invalid role";
        para.style.color="red";
    } else {
        para.innerText="";
    }
}

function getname() {
    let name = document.getElementById("Name").value;
    if(name.length==0 || name.length>15 || !isNaN(name)){
        para.innerText="Invalid name";
        para.style.color="red";
    } else {
        para.innerText="";
    }
}

function getemail() {
    let email = document.getElementById("email").value;
    if(email.length==0 || email.length>30 || !email.includes("@")){
        para.innerText="Invalid email";
        para.style.color="red";
    } else {
        para.innerText="";
    }
}

function getpassword() {
    let password = document.getElementById("password").value;
    if(password.length==0 || password.length!=6 || isNaN(password)){
        para.innerText="Password must be 6 digits";
        para.style.color="red";
    } else {
        para.innerText="";
    }
}

function getcity() {
    let city = document.getElementById("city").value;
    if(city.length==0 || city.length>30 || !isNaN(city)){
        para.innerText="Invalid city";
        para.style.color="red";
    } else {
        para.innerText="";
    }
}

function getaddress() {
    let address = document.getElementById("address").value;
    if(address.length==0 || address.length>35){
        para.innerText="Invalid address";
        para.style.color="red";
    } else {
        para.innerText="";
    }
}

function getphone() {
    let phoneno = document.getElementById("phoneno").value;
    if(phoneno.length!=10 || isNaN(phoneno)){
        para.innerText="Phone number must be 10 digits";
        para.style.color="red";
    } else {
        para.innerText="";
    }
}
</script>
</script>
</body>
</html>

