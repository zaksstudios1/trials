<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>


  <?php

//phpmailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php';
 

if(isset($_POST["addBlog"])){
  $title = $_POST["title"];
  $email = $_POST["email"];

sendNewsletterToAllSubscribers($title,$email);
}


function sendNewsletterToAllSubscribers($title, $email) {
   


    // Get new post data
    
    $subject = "New Blog Post: $title";
    $message = "Stay updated with our latest blog post! Read it here: http://yourwebsite.com/post.php?";

    // Get subscribers : loop through each subscriber and send email
    
    
    // while ($row = mysqli_fetch_assoc($subs)) {
    //     $to = $row['email'];

        // mail($to, $subject, $message);
    // }

    // mail($email, $subject, $message);



    $mail = new PHPMailer(true);
    try{
        //server settings
        $mail->SMTPDebug = 0;
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username = "zaksstudios1@gmail.com";
        $mail->Password = "whag nika goqg cvjh";
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        //recipients
        $mail->setFrom("zaksstudios1@gmail.com","johnking zaks");
        $mail->addAddress($email);
        $mail->Subject = "New Blog Post: $title";
        $mail->Body = "Stay updated with our latest blog post! Read it here: http://yourwebsite.com/post.php?";
        $mail->send();
    }
    catch(Exception $e){

    }
}



  ?>

  <form action="" method="post">
    <input type="text" name="title" name="title" required>
     <input type="email" name="email" name="email" required>
    <button type="submit" name="addBlog">Post</button>
  </form>

</body>

</html>