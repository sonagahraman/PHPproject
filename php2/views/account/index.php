<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <img src="<?=$_SESSION['avatar'] ?>" alt="" style ="width:100px; height:100px; border-radius:50%;">
    <h3>Salam <?= $_SESSION['fullname']; ?></h3>
   <ul>
    <li>
        <a href="/account">Profilim</a>
    </li>
       <li>
        <a href="/account/setting">Tenzimlemeler</a>
    </li>
       <li>
        <a href="/account/setting/update-password">Sifreni yenile</a>
    </li>
       <li>
        <a href="/account/setting/update-avatar">Profili yenile</a>
    </li>
    <li>
        <a href="/account/setting/update-info">Infonu yenile</a>
    </li>
      
   </ul>
</body>
</html>