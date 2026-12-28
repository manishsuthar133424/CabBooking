<!-- Smart Cab Booking System - User Booking History View -->
<!-- Location: views/user/history.php -->

<?php
    $queryArr = array_filter([
        'purpose' => $filters['purpose'] ?? '',
        'from_date' => $filters['from_date'] ?? '',
        'to_date' => $filters['to_date'] ?? '',
        'status' => $filters['status'] ?? ''
    ], fn($v) => $v !== '');
    $filterQuery = !empty($queryArr) ? '&' . http_build_query($queryArr) : '';
    $hasFilter = !empty($queryArr);
?>
<div class="container py-4">
    <div class="card-premium p-4 border-0 shadow-sm">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <h4 class="brand-font text-dark mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Your Booking History</h4>
            <div class="d-flex flex-wrap gap-2">
                <a href="index.php?controller=user&action=billReport<?= e($filterQuery) ?>" target="_blank" class="btn btn-primary-custom btn-sm px-3 py-2">
                    <i class="bi bi-printer me-1"></i> <?= $hasFilter ? 'Download Filtered Bill (PDF)' : 'Download All Bill (PDF)' ?>
                </a>
                <a href="index.php?controller=user&action=downloadBillCsv<?= e($filterQuery) ?>" class="btn btn-outline-success btn-sm px-3 py-2 fw-semibold">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i> <?= $hasFilter ? 'Export Filtered CSV' : 'Export All CSV' ?>
                </a>
            </div>
        </div>

        <!-- Filter by Purpose / Date / Status -->
        <form method="GET" action="index.php" class="bg-light border rounded-3 p-3 mb-4">
            <input type="hidden" name="controller" value="user">
            <input type="hidden" name="action" value="history">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-dark mb-1">Ride Purpose</label>
                    <input type="text" name="purpose" list="historyPurposeList" value="<?= e($filters['purpose'] ?? '') ?>"
                           class="form-control form-control-sm" placeholder="e.g. Office">
                    <datalist id="historyPurposeList">
                        <?php foreach (($purposes ?? []) as $p): ?>
                            <option value="<?= e($p) ?>">
                        <?php endforeach; ?>
                    </datalist>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-dark mb-1">From Date</label>
                    <input type="date" name="from_date" value="<?= e($filters['from_date'] ?? '') ?>" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-dark mb-1">To Date</label>
                    <input type="date" name="to_date" value="<?= e($filters['to_date'] ?? '') ?>" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-dark mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Status</option>
                        <?php foreach (['completed', 'ongoing', 'accepted', 'pending', 'cancelled'] as $st): ?>
                            <option value="<?= $st ?>" <?= ($filters['status'] ?? '') === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary-custom flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    <?php if ($hasFilter): ?>
                        <a href="index.php?controller=user&action=history" class="btn btn-sm btn-outline-secondary">Reset</a>
                    <?php endif; ?>
                </div>
            </div>
        </form>

        <!-- Bill Summary Cards -->
        <div class="row g-2 mb-4">
            <div class="col-6 col-md-3">
                <div class="bg-light border rounded-3 p-3 text-center">
                    <div class="small text-muted">Total Rides</div>
                    <div class="fs-5 fw-bold text-dark"><?= intval($summary['total_rides'] ?? count($history)) ?></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-light border rounded-3 p-3 text-center">
                    <div class="small text-muted">Completed</div>
                    <div class="fs-5 fw-bold text-success"><?= intval($summary['completed_rides'] ?? 0) ?></div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-light border rounded-3 p-3 text-center">
                    <div class="small text-muted">Total Distance</div>
                    <div class="fs-5 fw-bold text-dark"><?= number_format(floatval($summary['total_distance'] ?? 0), 2) ?> km</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded-3 p-3 text-center">
                    <div class="small text-muted">Total Bill Amount<?= !empty($filters['purpose']) ? ' (' . e($filters['purpose']) . ')' : '' ?></div>
                    <div class="fs-5 fw-bold text-primary">₹<?= number_format(floatval($summary['total_amount'] ?? 0), 2) ?></div>
                </div>
            </div>
        </div>
        
        <?php if (empty($history)): ?>
            <div class="text-center py-5">
                <i class="bi bi-calendar2-x text-muted display-1"></i>
                <h5 class="brand-font text-muted mt-3"><?= $hasFilter ? 'No matching rides found!' : 'No rides booked yet!' ?></h5>
                <p class="text-muted small"><?= $hasFilter ? 'Try changing or clearing your purpose/date filter.' : 'Your complete list of booking records will appear here.' ?></p>
                <?php if ($hasFilter): ?>
                    <a href="index.php?controller=user&action=history" class="btn btn-outline-primary mt-2">Show All Rides</a>
                <?php else: ?>
                    <a href="index.php?controller=user&action=dashboard" class="btn btn-primary-custom mt-3">Book Your First Ride</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-custom table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date & Time</th>
                            <th>Purpose</th>
                            <th>Route Details</th>
                            <th>Vehicle Type</th>
                            <th>Fare Amount</th>
                            <th>Trip Status</th>
                            <th>Payment Status</th>
                            <th>Bill / Review</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $ride): ?>
                            <tr>
                                <td><strong>#<?= $ride['id'] ?></strong></td>
                                <td>
                                    <div class="small fw-semibold"><?= date('d M Y', strtotime($ride['created_at'])) ?></div>
                                    <div class="text-muted small"><?= date('h:i A', strtotime($ride['created_at'])) ?></div>
                                </td>
                                <td>
                                    <?php if (!empty($ride['ride_purpose'])): ?>
                                        <a href="index.php?controller=user&action=history&purpose=<?= urlencode($ride['ride_purpose']) ?>"
                                           class="badge bg-info text-dark text-decoration-none" title="Filter by this purpose">
                                            <i class="bi bi-tag-fill me-1"></i><?= e($ride['ride_purpose']) ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="small"><i class="bi bi-geo-alt-fill text-success"></i> <strong>From:</strong> <?= e($ride['pickup_location']) ?></div>
                                    <?php if (!empty($ride['stops'])): ?>
                                        <?php foreach ($ride['stops'] as $st): ?>
                                            <div class="small mt-1 ps-2 border-start border-2 border-warning" style="font-size: 11px;">
                                                <i class="bi bi-signpost-split text-warning"></i> <strong>Stop #<?= intval($st['stop_order']) ?>:</strong> <?= e($st['stop_location']) ?>
                                                <span class="badge bg-warning text-dark ms-1" style="font-size: 9px;"><?= e(Booking::getStopPurposeLabel($st['stop_purpose'])) ?></span>
                                                <?php if ($st['stop_purpose'] === 'friend_pickup' && !empty($st['friend_name'])): ?>
                                                    <span class="text-muted">(<?= e($st['friend_name']) ?>)</span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    <div class="small mt-1"><i class="bi bi-geo-alt-fill text-danger"></i> <strong>To:</strong> <?= e($ride['drop_location']) ?></div>
                                    <div class="text-muted mt-1" style="font-size: 11px;">Est. Distance: <?= e($ride['distance']) ?> km</div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?= ucfirst(e($ride['vehicle_type'])) ?></span>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">₹<?= number_format($ride['actual_fare'] ?? $ride['estimated_fare'], 2) ?></span>
                                    <div class="text-muted small" style="font-size: 10px;"><?= ucfirst(e($ride['payment_method'])) ?></div>
                                </td>
                                <td>
                                    <?php 
                                        $badgeColor = 'bg-warning text-dark';
                                        if ($ride['status'] === 'completed') $badgeColor = 'bg-success';
                                        if ($ride['status'] === 'cancelled') $badgeColor = 'bg-danger';
                                        if ($ride['status'] === 'ongoing') $badgeColor = 'bg-primary';
                                    ?>
                                    <span class="badge <?= $badgeColor ?>"><?= ucfirst(e($ride['status'])) ?></span>
                                </td>
                                <td>
                                    <?php 
                                        $payBadge = $ride['payment_status'] === 'paid' ? 'bg-success' : 'bg-warning text-dark';
                                    ?>
                                    <span class="badge <?= $payBadge ?>"><?= ucfirst(e($ride['payment_status'])) ?></span>
                                </td>
                                <td>
                                    <?php if ($ride['status'] === 'completed' && $ride['payment_status'] === 'pending'): ?>
                                        <a href="index.php?controller=booking&action=payment&booking_id=<?= $ride['id'] ?>" class="btn btn-sm btn-success px-2 py-1 mb-1 fw-semibold">
                                            <i class="bi bi-credit-card me-1"></i> Pay Now
                                        </a>
                                    <?php endif; ?>
                                    <a href="index.php?controller=user&action=billReport&booking_id=<?= $ride['id'] ?>" target="_blank" class="btn btn-sm btn-outline-primary px-2 py-1 mb-1">
                                        <i class="bi bi-receipt"></i> Bill
                                    </a>
                                    <?php if ($ride['status'] === 'completed'): ?>
                                        <?php if (isset($ride['rating'])): ?>
                                            <!-- Review already submitted -->
                                            <div class="text-warning">
                                                <?php for($i=1; $i<=5; $i++): ?>
                                                    <i class="bi <?= $i <= $ride['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
                                                <?php endfor; ?>
                                                <div class="text-muted small mt-1" style="font-size: 11px; font-style: italic;">"<?= e($ride['review_text']) ?>"</div>
                                            </div>
                                        <?php else: ?>
                                            <!-- Review option button -->
                                            <button class="btn btn-sm btn-accent-custom px-3 py-1 fw-bold" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#reviewModal"
                                                    data-booking-id="<?= $ride['id'] ?>"
                                                    data-driver-name="<?= e($ride['driver_name'] ?? 'Driver') ?>">
                                                <i class="bi bi-star-fill"></i> Rate Driver
                                            </button>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

    </div>
</div>

<!-- Star Rating & Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-0 bg-light rounded-top-4 py-3">
                <h5 class="modal-title brand-font text-dark" id="reviewModalLabel"><i class="bi bi-star text-warning me-2"></i>Rate Your Trip</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="reviewForm">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <input type="hidden" name="booking_id" id="modal_booking_id">

                <div class="modal-body p-4 text-center">
                    <p class="text-muted">How was your ride experience with <strong id="modal_driver_name">Driver</strong>?</p>
                    
                    <!-- Stars Select -->
                    <div class="star-rating mb-3">
                        <input type="radio" id="star5" name="rating" value="5" required />
                        <label for="star5" title="5 stars"><i class="bi bi-star-fill"></i></label>
                        <input type="radio" id="star4" name="rating" value="4" />
                        <label for="star4" title="4 stars"><i class="bi bi-star-fill"></i></label>
                        <input type="radio" id="star3" name="rating" value="3" />
                        <label for="star3" title="3 stars"><i class="bi bi-star-fill"></i></label>
                        <input type="radio" id="star2" name="rating" value="2" />
                        <label for="star2" title="2 stars"><i class="bi bi-star-fill"></i></label>
                        <input type="radio" id="star1" name="rating" value="1" />
                        <label for="star1" title="1 star"><i class="bi bi-star-fill"></i></label>
                    </div>
                    
                    <div class="mb-3 text-start">
                        <label for="review_text" class="form-label fw-semibold text-dark">Leave a Comment (Optional)</label>
                        <textarea name="review_text" id="review_text" rows="3" class="form-control form-control-custom" placeholder="Share your experience (driving, cleanliness, route selection, etc.)"></textarea>
                    </div>
                </div>

                <div class="modal-footer border-0 bg-light rounded-bottom-4 py-3">
                    <button type="button" class="btn btn-secondary px-4 py-2" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-accent-custom px-4 py-2">Submit Rating</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Inject booking details dynamically into Review modal on show
    $('#reviewModal').on('show.bs.modal', function (e) {
        const button = $(e.relatedTarget);
        const bookingId = button.data('booking-id');
        const driverName = button.data('driver-name');
        
        $('#modal_booking_id').val(bookingId);
        $('#modal_driver_name').text(driverName);
    });
});
</script>
