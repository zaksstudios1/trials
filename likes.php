<?php 

$db = mysqli_connect("localhost","root","","trials");

if(isset($_POST['like'])){
    $user_id = $_POST['user_id'];
    $follow_user_id = $_POST['follow_user_id'];
    $check = mysqli_query($db, "SELECT * FROM likes where user_id='$user_id' && status = 'liked'");
    if(!mysqli_num_rows($check) > 0){
       $insert = mysqli_query($db, "INSERT INTO likes (`user_id`,`follow_user`,`status`) values ('$user_id','$follow_user_id','liked') ");
    }
    else{
       echo "<script>alert('cant like');</script>";
    }
}

if(isset($_POST['dislike'])){
    $user_id = $_POST['user_id'];
    $follow_user_id = $_POST['follow_user_id'];
    $dslike = mysqli_query($db, "delete from likes where user_id='$user_id' && follow_user='$follow_user_id'");
}

function no_likes($follow_user_i){
    global $db;
    $sql = mysqli_query($db, "SELECT count(*) as total_likes from likes where follow_user='$follow_user_i'");
    $result = mysqli_fetch_assoc($sql);
    echo $result['total_likes'];
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form action="" method="post">
        <input type="hidden" name="user_id" value="6">
        <input type="hidden" name="follow_user_id" value="5">
        <?php
            $verify=mysqli_query($db,"SELECT * FROM likes where user_id=6 && follow_user =5 && status='liked'");
            if(mysqli_num_rows($verify) > 0){
?>
  <button type="submit" name="dislike"><span><?php no_likes(5); ?></span> dislike</button>

<?php
            }
            else{
              ?>
              <button type="submit" name="like"><span><?php no_likes(5); ?></span> like</button>
              <?php
            }
        ?>
        
    </form>
    
</body>
</html>