<?php
session_start();
$con=mysqli_connect("localhost","root","","wfs_project");
if(!isset($_SESSION['role'])){
    header("Location: login.php");
    exit;
}
if(isset($_POST['approve'])){
    $req_id = $_POST['req_id'];
    $result=mysqli_query($con,"select book_title from book_requests where id={$req_id}");
    $r=mysqli_fetch_assoc($result);
    $book_title=$r['book_title'];

    mysqli_query($con,"update books1 set copies=copies-1 where title='{$book_title}' and copies>0");

    mysqli_query($con,"update book_requests set status='Approved' where id={$req_id}");

    
}

if(isset($_POST['reject'])){
    $req_id = $_POST['req_id'];
    mysqli_query($con,"update book_requests set status='Rejected' where id={$req_id}");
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
    <div class="portal-back">
        <h1>welcome to library books management system portal</h1>
    </div>
    <div class="portal-container1">
        <div class="portal-content1">
            <img src="portal.jpg" alt="">
            <div class="para"><h1><?php echo $_SESSION['name'];?> portals!</h1>
            The Library Portal is the dedicated online space where students, teachers, and administrators come together to access and manage all library-related services in one place. Through this portal, users can conveniently browse the digital catalog of books, check the availability of titles, reserve or issue books online, and monitor their borrowing history without having to visit the library physically. It provides personalized access for each user: students can see their issued books, due dates, and fines (if any), while teachers can request resources for their classes, and librarians can efficiently manage the entire system including book entry, updates, and issuing approvals. The portal also ensures transparency by providing real-time updates on newly added books, popular titles, and overdue reminders. With its user-friendly interface, secure login system, and responsive design, the portal serves as the central hub of the Library Book Management System, making reading, learning, and managing resources easier, faster, and more efficient for everyone involved.

            </div>
        </div>
    </div>
    <?php 
            if($_SESSION["role"]==="student"){
            ?>
    <div class="portal-container2">
        <div class="portal-server-data">
            
            <h1><?php echo $_SESSION['name']?>'s information </h1>
            <table border='1'>
                <tr><th>name</th><th>email</th><th>city</th><th>address</th><th>phone number</th></tr>
                <tr><td><?php echo $_SESSION['name']?></td>
                    <td style="color:green;"><?php echo $_SESSION['email']?></td>
                    <td><?php echo $_SESSION['city']?></td>
                    <td><?php echo $_SESSION['address']?></td>
                    <td><?php echo $_SESSION['phoneno']?></td>
                    </tr>
            </table>
             </div>
             </div>
            <?php } ?>
            <?php if($_SESSION["role"]==="admin"){?>
                <?php 
                    $con=mysqli_connect("localhost","root","","wfs_project");
                    $q="select * from students1";
                    $s=mysqli_query($con,$q);
                    echo "<div class='portal-container3'><div class='admin-portal-data'>
                        <h1>students information</h1>
                        <table border='1'>
                        <tr><th>name</th><th>email</th><th>city</th><th>address</th><th>phone number</th></tr>";
                    while($r=mysqli_fetch_assoc($s)){
                        echo "
                        <tr><td>{$r['name']}</td><td style='color:green'>{$r['email']}</td><td>{$r['city']}</td><td>{$r['address']}</td><td>{$r['phoneno']}</td></tr>
                        ";
                    }
                    echo "</table>
                        </div></div>";
                    ?>
                
                <?php }?>

                <?php if($_SESSION["role"]==="admin"){ ?>
                <div class="portal-container4">
                    <div class="portal-books">
                        <h1>Book Requests</h1>
                <table border="1">
                <tr><th>User Email</th><th>Book Title</th><th>Status</th><th>Action</th></tr>
                <?php
                    $s = mysqli_query($con,"select * from book_requests");
                    while($r = mysqli_fetch_assoc($s)){
                    echo "<tr>
                        <td>{$r['email']}</td>
                        <td>{$r['book_title']}</td>
                        <td>{$r['status']}</td>
                        <td>
                            <form method='post'>
                                <input type='hidden' name='req_id' value='{$r['id']}'>
                                <input type='submit' name='approve' value='Approve' class='btn'>
                                <input type='submit' name='reject' value='Reject' class='btn'>
                            </form>
                        </td>
                    </tr>";
                }
            ?>
         </table>
        </div>
                
         </div>
        <?php } ?>
        <?php if($_SESSION["role"]==="student"){ ?>
        <div class="portal-container4">
                <div class="portal-books">
                    <h1>Your Book Requests</h1>
            <table border="1">
            <tr><th>email</th><th>Book Title</th><th>Status</th></tr>
            <?php
                $email = $_SESSION['email'];
                $reqs = mysqli_query($con,"select * from book_requests where email='{$email}'");
                while($row = mysqli_fetch_assoc($reqs)){
                    echo "<tr>
                        <td>{$row['email']}</td>
                        <td>{$row['book_title']}</td>
                        <td>{$row['status']}</td>
                    </tr>";
                }
            ?>
               </table>
                </div>
            
             </div>
             <?php } ?>

       
       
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
