<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $account_type = $_POST['account_type'];
    $preferred_contact = $_POST['preferred_contact'];

    $check = $conn->prepare("select id from users where email=?");
    $check->bind_param('s', $email);
    $check->execute();
    $user = $check->get_result()->fetch_assoc();

    if (empty($name) || empty($email) || empty($pass) || empty($phone) || empty($dob) || empty($address) || empty($city) || empty($account_type) || empty($preferred_contact)) {
        echo "<script>alert('All fields are required.')</script>";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Email not in format.')</script>";
    } else if (!empty($user)) {
        echo "<script>alert('Email already registered.')</script>";
    } else {
        $pass = password_hash($_POST["pass"], PASSWORD_BCRYPT);

        $sql = $conn->prepare("insert into users(name, email, password, phone, dob, address, city, account_type, preferred_contact) values(?,?,?,?,?,?,?,?,?)");
        $sql->bind_param('sssssssss', $name, $email, $pass, $phone, $dob, $address, $city, $account_type, $preferred_contact);
        if ($sql->execute()) {
            header("Location:login.php");
            exit();
        } else {
            echo "Something went wrong";
        }
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Register</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <main>
        <h2 class="text-center py-4">Register</h2>
        <div class="container col-5 border rounded shadow py-4 my-4">
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label" for="name">Full Name</label>
                    <input type="text" class="form-control" name="name" id="name" />
                </div>

                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" class="form-control" name="email" id="email" />
                </div>

                <div class="mb-3">
                    <label class="form-label" for="pass">Password</label>
                    <input type="password" class="form-control" name="pass" id="pass" />
                </div>

                <div class="mb-3">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input type="text" class="form-control" name="phone" id="phone" />
                </div>

                <div class="mb-3">
                    <label class="form-label" for="dob">Date of Birth</label>
                    <input type="date" class="form-control" name="dob" id="dob" />
                </div>

                <div class="mb-3">
                    <label class="form-label" for="address">Address</label>
                    <textarea class="form-control" name="address" id="address" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="city">City</label>
                    <input type="text" class="form-control" name="city" id="city" />
                </div>

                <div class="mb-3">
                    <label class="form-label" for="account_type">Account Type</label>
                    <select class="form-select" name="account_type" id="account_type">
                        <option value="" selected>Select one</option>
                        <option value="Customer">Customer</option>
                        <option value="Staff">Staff</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="preferred_contact">Preferred Contact</label>
                    <select class="form-select" name="preferred_contact" id="preferred_contact">
                        <option value="" selected>Select one</option>
                        <option value="Email">Email</option>
                        <option value="Phone">Phone</option>
                        <option value="SMS">SMS</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Register</button>
                <a href="login.php" class="btn btn-link">Login</a>
            </form>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
