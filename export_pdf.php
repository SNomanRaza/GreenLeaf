<?php
include 'db.php';
if (!isset($_SESSION['id'])) {
    header("Location:login.php");
    exit();
}
require '../../PHP/CRUD/vendor/autoload.php';

$result = $conn->query("select plant_name, botanical_name, plant_category, selling_price, available_quantity, sunlight_requirement, watering_frequency, supplier_email, added_date from plants");

$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetTitle('GreenLeaf Plants');
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 10);

$html = '<h3>GreenLeaf - Plants List</h3>';
$html .= '<table border="1" cellspacing="0" cellpadding="4">
<tr>
<th><b>Plant Name</b></th>
<th><b>Botanical Name</b></th>
<th><b>Plant Category</b></th>
<th><b>Selling Price</b></th>
<th><b>Available Quantity</b></th>
<th><b>Sunlight Requirement</b></th>
<th><b>Watering Frequency</b></th>
<th><b>Supplier Email</b></th>
<th><b>Added Date</b></th>
</tr>';

while ($row = $result->fetch_assoc()) {
    $html .= '<tr>
    <td>' . $row['plant_name'] . '</td>
    <td>' . $row['botanical_name'] . '</td>
    <td>' . $row['plant_category'] . '</td>
    <td>' . $row['selling_price'] . '</td>
    <td>' . $row['available_quantity'] . '</td>
    <td>' . $row['sunlight_requirement'] . '</td>
    <td>' . $row['watering_frequency'] . '</td>
    <td>' . $row['supplier_email'] . '</td>
    <td>' . $row['added_date'] . '</td>
    </tr>';
}
$html .= '</table>';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('plants.pdf', 'D');
?>
