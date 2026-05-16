<?php
           session_start();
           if(!isset($_SESSION['role'])){
            header("Location: login.php");
            exit;
            }

            include "cnn_book.php";
            $role=$_SESSION['role'];



            function data(){
                $email = $_SESSION['email'];
               $con=mysqli_connect("localhost","root","","wfs_project");
                $s=mysqli_query($con,"select * from books1");
                while($r=mysqli_fetch_assoc($s)){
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
                    <input type='submit' name='issue' value='{$button_text}' class='btn' {$disable}/>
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
    <style>


#search {
  width: 500px;
  height: 50px;
  padding-left: 15px;
  font-size: 20px;
  font-family: serif;
  border-radius: 8px;
  border: 2px solid #4CAF50;
  outline: none;
  transition: box-shadow .2s;
  margin: 0 500px;
  position: absolute;
  top:100px;
}

#search:focus {
  border-color: #2e7d32;
  box-shadow: 0 0 10px rgba(46,125,50,.4);
}

.box {
  position: absolute;
  top: 180px;        /* chipka ke niche */
  left: 450px;
  width: 600px;
  max-height: 200px;
  overflow-y: auto;
  background: #fff;
  border: 1px solid #ddd;
  border-top: none;
  border-radius: 0 0 8px 8px;
  box-shadow: 0 4px 10px rgba(0,0,0,.1);
  z-index: 1000;
  display: none;    /* initially hidden */
  animation: fadein .2s ease-in-out;
  border-radius: 10px;
}

.box p {
  padding: 10px 15px;
  margin: 0;
  border-bottom: 1px solid #eee;
  font-size: 16px;
  cursor: pointer;
  transition: background .2s;
}

.box p:hover {
  background: #f5f5f5;
}

@keyframes fadein {
  from {opacity:0;transform:translateY(-5px)}
  to {opacity:1;transform:translateY(0)}
}



    </style>
</head>
<body>
    <?php include "navbar.php"?>
    <div class="dash-back">
            
        <h1>welcome to library books management system dashboard</h1>
    </div>
    <input type="text" id="search" placeholder="Search books…">
    <div class="box"></div>
    <div class="dash-container1">
        <div class="dash-content1">
            <img src="register.jpg" alt="">
            <p>
                The dashboard of the Library Book Management System serves as the central control panel where users can view and access all important features in one place. Once a user successfully logs in, the dashboard provides a clear and organized interface that displays personalized information based on their role—whether student, teacher, or librarian. For students and faculty, the dashboard shows quick access options such as searching books, viewing availability, checking currently issued books, monitoring due dates, and receiving notifications about returns or new arrivals. For librarians, the dashboard becomes a powerful tool for managing the entire library, offering features like adding new books, updating catalog details, approving book issues and returns, calculating fines, and generating reports on library usage. The dashboard also provides visual summaries such as the total number of books, active users, issued books, and overdue items, making it easier to track overall performance at a glance. By centralizing all major functions into a single screen, the dashboard reduces complexity, saves time, and ensures smooth navigation for every type of user. It acts as a bridge between the user and the system, presenting all information in a structured, user-friendly, and efficient manner, ultimately making the library experience more interactive and manageable.
            </p>
        </div>
    </div>
    <?php if($role==="admin"){  ?>
    <div class="dash-container2">
        <img src="library.jpg" alt="">
        <form class="dash-form" action="dashboard.php" method="post" onsubmit="return validateBookForm()">
            <h1>add books(admin only)</h1>
            <div id="errMsg" style="color:red"></div>
            <label for="title">title</label>
            <input type="text" name="title" id="title" placeholder="title" onkeyup="validateTitle()"/>
            <label for="author">author</label>
            <input type="text" name="author" id="author" placeholder="author" onkeyup="validateAuthor()"/>
            <label for="price">price</label>
            <input type="text" name="price" id="price" placeholder="price" onkeyup="validatePrice()"/>
            <label for="copies">copies</label>
            <input type="text" name="copies" id="copies" placeholder="copies" onkeyup="validateCopies()"/>
            <div class="btnn">
                <input type="submit" value="insert" name="insert" id="insert" class="btn"/>
            <input type="submit" value="update" name="update" id="update" class="btn"/>
            <input type="submit" value="delete" name="delete" id="delete" class="btn"/>
            </div>
            
        </form>
    </div>
    <?php }?>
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



<script>
    
const searchInput = document.getElementById('search');
const box = document.querySelector('.box');

searchInput.addEventListener('keyup', () => {
  const q = searchInput.value.trim();

  if (q.length > 0) {
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "book.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
      if (xhr.status === 200) {
        box.innerHTML = this.responseText;
        box.style.display = this.responseText.trim() ? 'block' : 'none';
      }
    };
    xhr.send("q=" + encodeURIComponent(q));
  } else {
   
    box.innerHTML = "";
    box.style.display = 'none';
  }
});


document.addEventListener('click', (e) => {
  if (!document.querySelector('.search-wrapper').contains(e.target)) {
    box.innerHTML = "";
    box.style.display = 'none';
  }

});
let errMsg = document.getElementById("errMsg");

function validateTitle(){
  let title=document.getElementById("title").value.trim();
  if(title.length==0 || title.length>100){
    errMsg.innerText="Invalid title";
    errMsg.style.color="red";
    return false;
  } else {
    errMsg.innerText="";
    return true;
  }
}

function validateAuthor(){
  let author=document.getElementById("author").value.trim();
  if(author.length==0 || author.length>100 || !isNaN(author)){
    errMsg.innerText="Invalid author";
    errMsg.style.color="red";
    return false;
  } else {
    errMsg.innerText="";
    return true;
  }
}

function validatePrice(){
  let price=document.getElementById("price").value.trim();
  if(price.length==0 || isNaN(price) || Number(price)<=0){
    errMsg.innerText="Invalid price (enter numeric > 0)";
    errMsg.style.color="red";
    return false;
  } else {
    errMsg.innerText="";
    return true;
  }
}

function validateCopies(){
  let copies=document.getElementById("copies").value.trim();
  if(copies.length==0 || isNaN(copies) || Number(copies)<0){
    errMsg.innerText="Invalid copies (enter numeric ≥ 0)";
    errMsg.style.color="red";
    return false;
  } else {
    errMsg.innerText="";
    return true;
  }
}

// block submission if any invalid
function validateBookForm(){
  let ok1=validateTitle();
  let ok2=validateAuthor();
  let ok3=validatePrice();
  let ok4=validateCopies();
  return ok1 && ok2 && ok3 && ok4;
}
</script>
</body>
</html>

