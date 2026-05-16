<?php
if(isset($_POST['q'])){
    $q = $_POST['q'];
    $con = mysqli_connect("localhost","root","","wfs_project");

    $q_safe = mysqli_real_escape_string($con,$q);
    $sql = "SELECT * FROM books1 WHERE title LIKE '%$q_safe%'";
    $res = mysqli_query($con,$sql);

    while($r = mysqli_fetch_assoc($res)){
        echo "<p style='color:black'>{$r['title']}</p>";
    }
}
?>
