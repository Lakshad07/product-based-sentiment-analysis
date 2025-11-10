<?php
// session + database
include '../../inc/admin-init.php';
include '../../inc/admin-session-check.php';
include '../../inc/db_connect.php';

// Grouped purchases by vendor and date
$query = "
    SELECT 
        p.vendor_id,
        v.name AS vendor_name,
        DATE(p.purchase_date) AS date,
        SUM(p.quantity) AS total_items,
        SUM(p.total_amount) AS total_cost
    FROM purchases p
    JOIN vendors v ON p.vendor_id = v.id
    GROUP BY p.vendor_id, DATE(p.purchase_date)
    ORDER BY DATE(p.purchase_date) DESC
";
$grouped_purchases = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vendor Purchase List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container { background: #fff; padding: 30px; margin-top: 40px; border-radius: 10px; }
        .table th, .table td { vertical-align: middle; }
        .print-button { margin-bottom: 20px; }
    </style>
</head>
<body>

<?php include '../admin-header.php'; ?>

<div class="container">
    <h3 class="mb-4 text-primary">Vendor Purchase History</h3>

    <div class="mb-3 d-flex justify-content-between">
        <button onclick="exportToExcel()" class="btn btn-success btn-sm">📁 Export to Excel</button>
    </div>

    <?php if (mysqli_num_rows($grouped_purchases) > 0): ?>
        <div class="accordion" id="purchaseAccordion">
            <?php $i = 1; while ($row = mysqli_fetch_assoc($grouped_purchases)): ?>
            <div class="accordion-item mb-3">
                <h2 class="accordion-header" id="heading<?= $i ?>">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $i ?>" aria-expanded="false" aria-controls="collapse<?= $i ?>">
                        Vendor: <?= htmlspecialchars($row['vendor_name']) ?> | ₹<?= number_format($row['total_cost'], 2) ?> | <?= date('d M Y', strtotime($row['date'])) ?>
                    </button>
                </h2>
                <div id="collapse<?= $i ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $i ?>" data-bs-parent="#purchaseAccordion">
                    <div class="accordion-body" id="section-<?= $i ?>">
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-outline-primary btn-sm mb-3" onclick="printSection('section-<?= $i ?>')">🖨️ Print</button>
                        </div>

                        <p><strong>Total Items:</strong> <?= $row['total_items'] ?></p>

                        <?php
                            // Fetch all items for this vendor and date
                            $vendor_id = $row['vendor_id'];
                            $date = $row['date'];
                            $items_query = mysqli_query($conn, "
                                SELECT p.*, m.title 
                                FROM purchases p
                                JOIN mytable m ON p.product_id = m.id
                                WHERE p.vendor_id = '$vendor_id' AND DATE(p.purchase_date) = '$date'
                            ");
                        ?>

                        <table class="table table-bordered table-hover table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Unit Price (₹)</th>
                                    <th>Subtotal (₹)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($item = mysqli_fetch_assoc($items_query)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($item['title']) ?></td>
                                    <td><?= $item['quantity'] ?></td>
                                    <td><?= number_format($item['purchase_price'], 2) ?></td>
                                    <td><?= number_format($item['total_amount'], 2) ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
            <?php $i++; endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No purchases recorded yet.</div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Print specific section
function printSection(id) {
    var content = document.getElementById(id).innerHTML;
    var win = window.open('', '', 'height=700,width=900');
    win.document.write('<html><head><title>Print Section</title>');
    win.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">');
    win.document.write('</head><body>');
    win.document.write(content);
    win.document.write('</body></html>');
    win.document.close();
    win.print();
}

// Export entire accordion to Excel
function exportToExcel() {
    var dataType = 'application/vnd.ms-excel';
    var tableHTML = document.getElementById('purchaseAccordion').outerHTML.replace(/ /g, '%20');
    var filename = 'vendor-purchase-history.xls';
    
    var downloadLink = document.createElement("a");
    document.body.appendChild(downloadLink);

    if (navigator.msSaveOrOpenBlob) {
        var blob = new Blob(['\ufeff', tableHTML], { type: dataType });
        navigator.msSaveOrOpenBlob(blob, filename);
    } else {
        downloadLink.href = 'data:' + dataType + ', ' + tableHTML;
        downloadLink.download = filename;
        downloadLink.click();
    }
}
</script>

</body>
</html>
