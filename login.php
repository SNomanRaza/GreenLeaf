<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $pass = $_POST['pass'];

    $sql = $conn->prepare("select id, name, password from users where email=?");
    $sql->bind_param('s', $email);
    $sql->execute();
    $sql->bind_result($id, $name, $password);
    $sql->fetch();

    if (empty($email) || empty($pass)) {
        echo "<script>alert('Field must be filled.')</script>";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Email not in format.')</script>";
    } else if ($id && password_verify($pass, $password)) {
        $_SESSION['id'] = $id;
        $_SESSION['name'] = $name;
        header("Location:dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid email or password')</script>";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Login</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <main>
        <h3 class="text-center py-4 my-4">Login</h3>
        <div class="container col-5 border rounded shadow py-4 my-4">
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" class="form-control" name="email" id="email" autocomplete="email" />
                </div>

                <div class="mb-3">
                    <label class="form-label" for="pass">Password</label>
                    <input type="password" class="form-control" name="pass" id="pass" autocomplete="current-password" />
                </div>

                <button type="submit" class="btn btn-primary">Login</button>
                <a href="register.php" class="btn btn-link">Register</a>
            </form>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
