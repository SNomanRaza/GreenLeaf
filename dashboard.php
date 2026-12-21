<?php
include 'db.php';
if (!isset($_SESSION['id'])) {
    header("Location:login.php");
    exit();
}
$name = $_SESSION['name'];
$result = $conn->query("select id, plant_name, botanical_name, plant_category, selling_price, available_quantity, sunlight_requirement, watering_frequency, supplier_email, added_date from plants");
?>
<!doctype html>
<html lang="en">
<head>
    <title>Dashboard</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        .plants-table thead th {
            background: linear-gradient(90deg, #121212, #474847, #93a294, #8fa890);
            background-size: 300% 300%;
            animation: gradientMove 4s ease infinite;
            color: white;
            text-align: center;
        }

        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        .plants-table tbody tr {
            transition: all 0.3s ease;
        }

        .plants-table tbody tr:hover {
            background-color: #e8e193;
            transform: scale(1.01) translateY(-3px);
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-sm navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="dashboard.php">GreenLeaf</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavId">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="export_pdf.php">Generate PDF</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="export_csv.php">Generate Excel (CSV)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="add_plant.php">Add Plant</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <div class="container mt-3">
            <div class="toast-container position-fixed top-0 end-0 p-3">
                <div id="welcomeToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3000" data-bs-autohide="true">
                    <div class="toast-header">
                        <strong class="me-auto">GreenLeaf</strong>
                        <small>Just now</small>
                        <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
                    </div>
                    <div class="toast-body">
                        Welcome, <?php echo htmlspecialchars($name); ?>! Welcome to GreenLeaf.
                    </div>
                </div>
            </div>
        </div>

        <div class="container my-4">
            <div id="plantCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#plantCarousel" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#plantCarousel" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#plantCarousel" data-bs-slide-to="2"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=1200&h=500&fit=crop" class="d-block w-100" alt="Indoor Plants" style="height:400px; object-fit:cover;">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Indoor Plants</h5>         
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?w=1200&h=500&fit=crop" class="d-block w-100" alt="Garden Plants" style="height:400px; object-fit:cover;">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Garden Plants</h5>                
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="https://images.unsplash.com/photo-1459411552884-841db9b3cc2a?w=1200&h=500&fit=crop" class="d-block w-100" alt="Flowering Plants" style="height:400px; object-fit:cover;">
                        <div class="carousel-caption d-none d-md-block">
                            <h5>Flowering Plants</h5>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#plantCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#plantCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>

        <div class="container my-4">
            <h4 class="mb-3">Plants List</h4>
            <div class="table-responsive">
                <table class="table table-bordered table-striped plants-table">
                    <thead>
                        <tr>
                            <th>Plant Name</th>
                            <th>Botanical Name</th>
                            <th>Plant Category</th>
                            <th>Selling Price</th>
                            <th>Available Quantity</th>
                            <th>Sunlight Requirement</th>
                            <th>Watering Frequency</th>
                            <th>Supplier Email</th>
                            <th>Added Date</th>
                            <th>Action</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?= $row["plant_name"] ?></td>
                            <td><?= $row["botanical_name"] ?></td>
                            <td><?= $row["plant_category"] ?></td>
                            <td><?= $row["selling_price"] ?></td>
                            <td><?= $row["available_quantity"] ?></td>
                            <td><?= $row["sunlight_requirement"] ?></td>
                            <td><?= $row["watering_frequency"] ?></td>
                            <td><?= $row["supplier_email"] ?></td>
                            <td><?= $row["added_date"] ?></td>
                            <td>
                                <a class="btn btn-sm btn-primary" href="edit_plant.php?id=<?= $row['id'] ?>">Edit</a>
                            </td>
                            <td>
                                <a class="btn btn-sm btn-danger" href="delete_plant.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this plant?')">Delete</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toastEl = document.getElementById('welcomeToast');
        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    </script>
</body>
</html>
