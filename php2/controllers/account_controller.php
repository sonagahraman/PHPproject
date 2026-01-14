<?php
 
 function account_index(){
   include 'views/account/index.php';
 };

 function account_setting(){
    echo "Tenzimlemer";
 };

 function account_update_password(){
   include 'views/account/update_password.php';
 };

 function update_password(){
    global $db;
    $kohne = $_POST['current_password'];
    $yeni = $_POST['new_password'];
    $yeni_tesdiq = $_POST['confirm_password'];
    $query = mysqli_query($db, "SELECT `id`, `password` from `users` where `id` = '{$_SESSION['id']}'");
    $row = mysqli_fetch_assoc($query);
    if(md5($kohne) !== $row['password']){
        echo "Hazirki sifre yanlisdir";
        header('refresh:4; url=/account/setting/update-password');
        exit();
    }
    if($yeni !== $yeni_tesdiq){
        echo "Yeni sifreler eyni deyil";
        header('refresh:4; url=/account/setting/update-password');
        exit();
    }
   if(md5($kohne) === md5($yeni)){
        echo "Yeni sifre hazirki sifreden ferqli olmalidir";
        header('refresh:4; url=/account/setting/update-password');
        exit();
    }
    $update = mysqli_query($db, "UPDATE `users` set `password` = 'md5({$yeni})' where `id` = {$_SESSION['id']}");
   
    if($update){
        echo "Sifre ugurla yenilendi";
        header('refresh:2; url=/account');
        exit();
   }else{
    echo "Sifre yenilenmesi zamani sehv bas verdi";
    header('refresh:2; url=/account/setting/update-password');
    exit();
    }

 };
  function account_update_avatar(){
    include 'views/account/update_avatar.php';
  };

 function update_avatar(){
  global $db;
  $my_id = $_SESSION['id'];
  $name = $_FILES['avatar']['name'];
  $tmp_name = $_FILES['avatar']['tmp_name'];
  $type = $_FILES['avatar']['type'];
  if(!in_array($type, ALLOWED_TYPES)){
    echo "Yuklediyiniz fayl tipi uygun deyil";
    header('refresh:4; url=/account/setting/update-avatar');
    exit();
  }
  if(!is_dir(UPLOAD_DIR)){
    echo "Upload qovlugu movcud deyil";
    return;
  }
   move_uploaded_file($tmp_name, UPLOAD_DIR . $name);
   $query = mysqli_query($db, "UPDATE `users` set `avatar` = '$name' where `id` = $my_id");

   if($query){
    $_SESSION['avatar'] = "/uploads/$name";
    echo "Avatar ugurla yenilendi";
    header('refresh:2; url=/account');
    exit();
  }else{
    echo "Avatar yenilenmesi zamani sehv bas verdi";
    header('refresh:4; url=/account/setting/update-avatar');
    exit();
   }
 };

 function account_update_info(){
  global $db;
 $my_id = $_SESSION['id'];
  $query = mysqli_query($db, "SELECT * from `users` where `id` = '$my_id'");

  $info = mysqli_fetch_assoc($query);
  include 'views/account/update_info.php';
 };

 function update_info(){
  global $db;
   $my_id = $_SESSION['id'];

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];

    $query = mysqli_query($db, "UPDATE `users` set `fullname` = '$fullname', `username` = '$username' where `id` = '$my_id'");
    if($query){
      $_SESSION['fullname'] = $fullname;
      $_SESSION['username'] = $username;
      echo "Melumatlar ugurla yenilendi";
      header('refresh:2; url=/account/setting/update-info');
      exit();
    }else{
      echo "Melumatlarin yenilenmesi zamani sehv bas verdi";
      header('refresh:4; url=/account/setting/update-info');
      exit();
    }

 };
