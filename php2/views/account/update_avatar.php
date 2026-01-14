<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Update Avatar</h1>
    <?php if(isset($_SESSION['avatar']) && !empty($_SESSION)) : ?>
        <img src="<?php echo $_SESSION['avatar']; ?>" alt="Current Avatar" style="width:100px; height:100px; border-radius:50%;">
    <?php endif; ?>
    <form action="/account/setting/update-avatar" method="POST" enctype="multipart/form-data">
        <input type="file" name="avatar" accept="image/jpeg, image/png">
        <button type="submit">Update Avatar</button>
    </form>
</body>
</html>