<?php
include 'db.php';
if (!isset($_SESSION['id'])) {
    header("Location:login.php");
    exit();
}

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = $conn->prepare("select plant_name, botanical_name, plant_category, selling_price, available_quantity, sunlight_requirement, watering_frequency, supplier_email, added_date from plants where id=?");
    $sql->bind_param('i', $id);
    $sql->execute();
    $plant = $sql->get_result()->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $plant_name = $_POST['plant_name'];
    $botanical_name = $_POST['botanical_name'];
    $plant_category = $_POST['plant_category'];
    $selling_price = $_POST['selling_price'];
    $available_quantity = $_POST['available_quantity'];
    $sunlight_requirement = $_POST['sunlight_requirement'];
    $watering_frequency = $_POST['watering_frequency'];
    $supplier_email = $_POST['supplier_email'];
    $added_date = $_POST['added_date'];

    $sql = $conn->prepare("update plants set plant_name=?, botanical_name=?, plant_category=?, selling_price=?, available_quantity=?, sunlight_requirement=?, watering_frequency=?, supplier_email=?, added_date=? where id=?");
    $sql->bind_param('sssdissssi', $plant_name, $botanical_name, $plant_category, $selling_price, $available_quantity, $sunlight_requirement, $watering_frequency, $supplier_email, $added_date, $id);
    if ($sql->execute()) {
        header("Location:dashboard.php");
        exit();
    } else {
        echo "Something Went Wrong";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Edit Plant</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <main>
        <h3 class="text-center py-4">Edit Plant</h3>
        <div class="container col-6 border rounded shadow py-4 my-4">
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Plant Name</label>
                    <input type="text" class="form-control" name="plant_name" value="<?= $plant['plant_name'] ?>" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Botanical Name</label>
                    <input type="text" class="form-control" name="botanical_name" value="<?= $plant['botanical_name'] ?>" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Plant Category</label>
                    <input type="text" class="form-control" name="plant_category" value="<?= $plant['plant_category'] ?>" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Selling Price</label>
                    <input type="number" step="0.01" class="form-control" name="selling_price" value="<?= $plant['selling_price'] ?>" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Available Quantity</label>
                    <input type="number" class="form-control" name="available_quantity" value="<?= $plant['available_quantity'] ?>" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Sunlight Requirement</label>
                    <input type="text" class="form-control" name="sunlight_requirement" value="<?= $plant['sunlight_requirement'] ?>" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Watering Frequency</label>
                    <input type="text" class="form-control" name="watering_frequency" value="<?= $plant['watering_frequency'] ?>" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Supplier Email</label>
                    <input type="email" class="form-control" name="supplier_email" value="<?= $plant['supplier_email'] ?>" />
                </div>

                <div class="mb-3">
                    <label class="form-label">Added Date</label>
                    <input type="date" class="form-control" name="added_date" value="<?= $plant['added_date'] ?>" />
                </div>

                <button type="submit" class="btn btn-primary">Update Plant</button>
                <a href="dashboard.php" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
