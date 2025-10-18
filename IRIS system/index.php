<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in Page</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="style.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    <main class="form-signin w-100 m-auto">

        <!-- Logo and Titles start -->
        <img class="Logo" src="/img/IRIS-Logo.png" alt="logo">
        <h1>Integrated Reporting & Integrity System</h1>
        <h2> เข้าสู่ระบบ</h2>
        <!-- Logo and Titles end -->
         
        <!-- Form start -->
        <form action="check_login.php" method="POST">
            <div class="form-group">
                <label for="text"> รหัสประจำตัว</label>
                <input type="text"  id="txtusername" name="txtusername" class="form-control">
            </div>
            <div class="form-group">
                <label for="password"> รหัสประจำประชาชน</label>
                <input type="password" id="txtpassword" name="txtpassword" class="form-control">
            </div>
            <button class="btn btn-primary w-100 py-2" type="submit">Log in</button>
    </main>
    <!-- Form end -->

    <!-- Footer start -->
    <?php include 'footer.php'; ?>
    <!-- Footer end -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
</body>

</html>