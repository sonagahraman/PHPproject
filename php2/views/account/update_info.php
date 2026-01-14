<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Update info</h1>
    <form action="/account/setting/update-info" method="POST">
        <input type="text" name="fullname" placeholder="Full Name" value= "<?= $info['fullname'] ?>">
        <input type="text" name="username" placeholder="Username" value= "<?= $info['username'] ?>">
        <button type="submit">Update Info</button>
    </form>
</body>
</html>