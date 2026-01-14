<?php
 
 function signup(){
    include './views/auth/signup.php';
 }
 //POST
 function sign_up(){
    global $db;
     $fullname = $_POST['fullname'];
     $username = $_POST['username'];
    $password = md5($_POST['password']);
    // die("INSERT INTO `users`(`fullname`,`username`, `password`) VALUES ('{$fullname}', '{$username}', '{$password}')");

    $insert = mysqli_query($db,"INSERT INTO `users`(`fullname`,`username`, `password`) VALUES ('{$fullname}', '{$username}', '{$password}')");

    if($insert){
        echo "Ugurlu qeydiyyat";
        header('refresh:2; url=/');
        exit();
    }else{
        echo "Sehv bas verdi";
        header('refresh:2; url=/auth/signup');
        exit();
    };
    }
 
 function signin(){
    include './views/auth/signin.php';

 }
 function sign_in(){
   global $db;
   $username  = $_POST['username'];
   $password  = md5($_POST['password']);
  $query = mysqli_query(
    $db,
    "SELECT `id`, `username`, `password`, `fullname`
     FROM `users`
     WHERE `username` = '{$username}' AND `password` = '{$password}'"
);

   $count = mysqli_num_rows($query);
   if($count > 0){
   $row = mysqli_fetch_assoc($query);
   $_SESSION['auth'] = true;
   $_SESSION['id'] = $row['id'];
   $_SESSION['username'] = $row['username'];
   $_SESSION['fullname'] = $row['fullname'];
  echo "Ugurlu giris";
  header('refresh:3; url=/');
      exit();
   }else{
      echo "Sehv username ve ya password";
      header('refresh:3; url=/auth/signin');
      exit();
   }

 }