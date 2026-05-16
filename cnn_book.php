
<?php 
$con=mysqli_connect("localhost","root","","wfs_project");
            $q="create table if not exists books1(
                                    title varchar(100) primary key,
                                    author varchar(100),
                                    price float,
                                    copies int)";
            mysqli_query($con,$q);

            $book="create table if not exists book_requests(
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        email VARCHAR(50),         
                        book_title VARCHAR(100),  
                        status VARCHAR(20) DEFAULT 'Pending'
                        )";
            mysqli_query($con,$book);

            if(isset($_POST['issue'])){
                $book_title = $_POST['book_title'];
                $email = $_SESSION['email'];
                $select="select * from book_requests where email='{$email}' and book_title='{$book_title}' and status='Pending'";
                $check = mysqli_query($con,$select);
                if(mysqli_num_rows($check) == 0){
                   $insert = "insert into book_requests (email, book_title, status)  values ('{$email}','{$book_title}','Pending')";

                    mysqli_query($con,$insert);
                    echo "<script>alert('Book request sent to admin!');</script>";
                } else {
                    echo "<script>alert('You already have a pending request for this book.');</script>";
                }
            }
            ?>