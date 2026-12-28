<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isSingle ? 'Ride Invoice #' . intval($rides[0]['id']) : 'Cab Ride Bill Statement' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f1f5f9; font-family: 'Segoe UI', Arial, sans-serif; color: #1e293b; }
        .invoice-box { max-width: 960px; margin: 24px auto; background: #fff; border-radius: 12px; padding: 32px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        @media print {
            body { background: #fff; }
            .invoice-box { box-shadow: none; margin: 0; padding: 12px; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <a href="index.php?controller=user&action=history" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to History
            </a>
            <div class="d-flex gap-2">
                <?php if (!$isSingle): ?>
                    <?php
                        $csvQueryArr = array_filter($filters, fn($v) => $v !== '');
                        $csvQuery = !empty($csvQueryArr) ? '&' . http_build_query($csvQueryArr) : '';
                    ?>
                    <a href="index.php?controller=user&action=downloadBillCsv<?= e($csvQuery) ?>" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Download CSV
                    </a>
                <?php endif; ?>
                <button type="button" onclick="window.print()" class="btn btn-primary btn-sm px-3">
                    <i class="bi bi-printer me-1"></i> Print / Save as PDF
                </button>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-start border-bottom pb-3 mb-4">
            <div>
                <h3 class="fw-bold text-primary mb-1"><i class="bi bi-taxi-front-fill me-2"></i>Smart Cab Booking</h3>
                <div class="text-muted small">
                    <?= $isSingle ? 'Single Ride Invoice Receipt' : 'Ride Expense Bill Statement' ?>
                </div>
            </div>
            <div class="text-md-end mt-2 mt-md-0 small">
                <div><strong>Generated On:</strong> <?= date('d M Y, h:i A') ?></div>
                <div><strong>Passenger:</strong> <?= e($user['name'] ?? 'Customer') ?></div>
                <div><strong>Email:</strong> <?= e($user['email'] ?? '') ?></div>
                <div><strong>Phone:</strong> <?= e($user['phone'] ?? '') ?></div>
            </div>
        </div>

        <?php if (!empty($filters['purpose']) || !empty($filters['from_date']) || !empty($filters['to_date']) || !empty($filters['status'])): ?>
            <div class="alert alert-light border small mb-4">
                <strong>Applied Filters:</strong>
                <?php if (!empty($filters['purpose'])): ?>
                    <span class="badge bg-info text-dark ms-1">Purpose: <?= e($filters['purpose']) ?></span>
                <?php endif; ?>
                <?php if (!empty($filters['from_date'])): ?>
                    <span class="badge bg-secondary ms-1">From: <?= e($filters['from_date']) ?></span>
                <?php endif; ?>
                <?php if (!empty($filters['to_date'])): ?>
                    <span class="badge bg-secondary ms-1">To: <?= e($filters['to_date']) ?></span>
                <?php endif; ?>
                <?php if (!empty($filters['status'])): ?>
                    <span class="badge bg-secondary ms-1">Status: <?= ucfirst(e($filters['status'])) ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($rides)): ?>
            <div class="text-center py-5 text-muted">
                No rides found for the selected filter.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-bordered align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>Booking ID</th>
                            <th>Date & Time</th>
                            <th>Purpose</th>
                            <th>Route & Stops</th>
                            <th>Vehicle</th>
                            <th class="text-end">Distance</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Fare (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rides as $ride): ?>
                            <?php $fare = floatval($ride['actual_fare'] ?? $ride['estimated_fare']); ?>
                            <tr>
                                <td><strong>#<?= intval($ride['id']) ?></strong></td>
                                <td>
                                    <?= date('d M Y', strtotime($ride['created_at'])) ?><br>
                                    <span class="text-muted"><?= date('h:i A', strtotime($ride['created_at'])) ?></span>
                                </td>
                                <td><?= !empty($ride['ride_purpose']) ? e($ride['ride_purpose']) : '<span class="text-muted">-</span>' ?></td>
                                <td>
                                    <div><strong>From:</strong> <?= e($ride['pickup_location']) ?></div>
                                    <?php if (!empty($ride['stops'])): ?>
                                        <?php foreach ($ride['stops'] as $st): ?>
                                            <div class="text-muted ps-2">
                                                ↳ Stop #<?= intval($st['stop_order']) ?>: <?= e($st['stop_location']) ?>
                                                (<?= e(Booking::getStopPurposeLabel($st['stop_purpose'])) ?><?= ($st['stop_purpose'] === 'friend_pickup' && !empty($st['friend_name'])) ? ': ' . e($st['friend_name']) : '' ?>)
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    <div><strong>To:</strong> <?= e($ride['drop_location']) ?></div>
                                    <?php if (!empty($ride['driver_name'])): ?>
                                        <div class="text-muted">Driver: <?= e($ride['driver_name']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><?= ucfirst(e($ride['vehicle_type'])) ?></td>
                                <td class="text-end"><?= number_format(floatval($ride['distance']), 2) ?> km</td>
                                <td class="text-center">
                                    <?= ucfirst(e($ride['status'])) ?><br>
                                    <span class="text-muted"><?= ucfirst(e($ride['payment_status'])) ?></span>
                                </td>
                                <td class="text-end fw-semibold">₹<?= number_format($fare, 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="5" class="text-end">TOTAL (<?= intval($billableCount) ?> billable ride<?= $billableCount === 1 ? '' : 's' ?>, excl. cancelled):</th>
                            <th class="text-end"><?= number_format($totalDistance, 2) ?> km</th>
                            <th></th>
                            <th class="text-end text-primary fs-6">₹<?= number_format($totalAmount, 2) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        <?php endif; ?>

        <div class="text-center text-muted small border-top pt-3 mt-4">
            This is a computer-generated bill statement from Smart Cab Booking System.
        </div>
    </div>
</body>
</html>
