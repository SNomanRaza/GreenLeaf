<?php
include 'db.php';
if (!isset($_SESSION['id'])) {
    header("Location:login.php");
    exit();
}

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="plants.csv"');

$output = fopen("php://output", "w");
fputcsv($output, ['Plant Name', 'Botanical Name', 'Plant Category', 'Selling Price', 'Available Quantity', 'Sunlight Requirement', 'Watering Frequency', 'Supplier Email', 'Added Date']);

$result = $conn->query("select plant_name, botanical_name, plant_category, selling_price, available_quantity, sunlight_requirement, watering_frequency, supplier_email, added_date from plants");
while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}
fclose($output);
exit();
?>
