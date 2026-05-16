<?php
           session_start();
           if(!isset($_SESSION['role'])){
                header("Location: login.php");
                exit;
                }
           include "cnn_book.php";
            function data(){
               $con=mysqli_connect("localhost","root","","wfs_project");
                    
                $s=mysqli_query($con,"select * from books1");
                while($r=mysqli_fetch_assoc($s)){
                    $email = $_SESSION['email'];
                    $check=mysqli_query($con,"select * from book_requests where email='{$email}' and book_title='{$r['title']}' and status='panding'");
                    $pending=mysqli_num_rows($check)>0;
                    $disable="";
                    $button_text="isuue book";
                    if($r['copies']<=0){
                        $disable="disabled";
                        $button_text="Out of Stock";
                    }
                    else if($pending){
                        $disable="disabled";
                        $button_text="request pending";
                    }
                    echo "<div class='book-card'>
                    <img src='books.jpg'/>
                    <h2>".$r['title']."</h2>
                    <p><strong>Author:</strong> ".$r['author']."</p>
                    <p><strong>Price:</strong> ₹".$r['price']."</p>
                    <p><strong>Copies:</strong> ".$r['copies']."</p>
                    <form method='post'>
                    <input type='hidden' name='book_title' value='".$r['title']."'>
                    <input type='submit' name='issue' value='{$button_text}' class='btn' {$disable}>
                    </form>
                    </div>";
                }
            }
           
            if(isset($_POST['insert'])){
                $title=$_POST['title'];
                $author=$_POST['author'];
                $price=$_POST['price'];
                $copies=$_POST['copies'];
                $i="insert into books1 values('{$title}','{$author}',{$price},{$copies})";
                mysqli_query($con,$i);
                 header("Location: dashboard.php"); 
                exit;
            }
            if(isset($_POST['delete'])){
                $title=$_POST['title'];
                $author=$_POST['author'];
                $price=$_POST['price'];
                $copies=$_POST['copies'];
                $d="delete from books1 where title='{$title}'";
                mysqli_query($con,$d);
                 header("Location: dashboard.php"); 
                exit;
            }
            if(isset($_POST['update'])){
                $title=$_POST['title'];
                $author=$_POST['author'];
                $price=$_POST['price'];
                $copies=$_POST['copies'];
                $u="update books1 set author='{$author}' , price='{$price}' , copies={$copies} where title='{$title}'";
                mysqli_query($con,$u);
               header("Location: dashboard.php"); 
                exit;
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
    <div class="home-back">
        
        <h1>welcome to library books management system home</h1>
    </div>
    <div class="home-container1">
        <div class="home-content1">
            <img src="library.jpg" alt="">
            <div class="para"><h1>hello and welcome dear <?php echo $_SESSION['name']?></h1>
            The Library Book Management System is a comprehensive software solution created 
                to manage and streamline all activities of a library in an efficient, 
                accurate, and user-friendly manner. In today’s digital age, libraries play 
                a vital role in the academic growth of students and the research needs of 
                teachers, but managing thousands of books and records manually is time-consuming and prone
                 to errors. This system provides a centralized platform where users such as students, 
                 faculty, and librarians can access, update, and monitor library resources with ease. 
                 It allows readers to search books by title, author, subject, or category, and also 
                 provides the facility to issue, renew, and return books seamlessly without delays. 
                 The system maintains detailed records of issued and returned books, calculates fines 
                 for overdue items, and ensures that no duplication or loss of information occurs. With features like automated cataloging, 
                 user account management, reservation of books, and instant availability status, the system minimizes manual workload and improves overall productivity. Librarians can generate reports, monitor stock, and keep track of all resources systematically, while users receive notifications and reminders regarding book due dates and new arrivals. By digitizing the entire process, the Library Book Management System not only saves time and reduces paperwork but also ensures accuracy, transparency, and smooth functioning of the library. Ultimately, it serves as a bridge between knowledge and readers by making information accessible anytime, fostering a culture of learning, and enhancing the library experience for all.

            </div>
        </div>
    </div>
    <div class="dash-container3">
        <div class="dash-books-data">
            <?php  data();?>    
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
