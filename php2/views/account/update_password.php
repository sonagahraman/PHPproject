<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/account/setting/update-password" method="POST">
        <input type="password" name="current_password" placeholder="Hazirki sifre">
        <input type="password" name="new_password" placeholder="Yeni şifre">
        <input type="password" name="confirm_password" placeholder="Yeni şifreni tesdiqle">
        <button type="submit">Şifreni Yenile</button>
    </form>
</body>
</html>