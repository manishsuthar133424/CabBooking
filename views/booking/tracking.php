<!-- Smart Cab Booking System - Live Trip Tracking View -->
<!-- Location: views/booking/tracking.php -->

<div class="container py-4">
    <div class="row">
        
        <!-- Interactive Tracking Map Canvas -->
        <div class="col-lg-8 mb-4">
            <div class="card-premium p-4 border-0 shadow-sm">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div>
                        <h5 class="brand-font text-dark mb-0"><i class="bi bi-geo-alt-fill text-primary me-2"></i>Live Journey Tracker</h5>
                        <small class="text-muted" id="liveHeadingSubtitle">Connecting to live ride telemetry...</small>
                    </div>
                    <span id="tripStatusBadge" class="badge bg-primary px-3 py-2 rounded-pill"><span class="pulse-indicator"></span> Syncing GPS...</span>
                </div>

                <!-- Live Ride Progress Stepper -->
                <div class="ride-stepper" id="rideStepper">
                    <div class="ride-step active" data-step="pending">
                        <div class="step-dot"><i class="bi bi-search"></i></div>
                        <div>Requested</div>
                    </div>
                    <div class="ride-step" data-step="accepted">
                        <div class="step-dot"><i class="bi bi-car-front-fill"></i></div>
                        <div>Cab Arriving</div>
                    </div>
                    <div class="ride-step" data-step="ongoing">
                        <div class="step-dot"><i class="bi bi-signpost-2-fill"></i></div>
                        <div>On Trip</div>
                    </div>
                    <div class="ride-step" data-step="completed">
                        <div class="step-dot"><i class="bi bi-flag-fill"></i></div>
                        <div>Arrived</div>
                    </div>
                </div>
                
                <div class="map-canvas-container">
                    <!-- Floating Map HUD -->
                    <div class="map-hud-top">
                        <span class="map-hud-chip" id="mapEtaChip">
                            <i class="bi bi-clock-fill text-warning"></i> ETA: <strong id="hud_eta">--</strong>
                        </span>
                        <div class="d-flex gap-1">
                            <button type="button" class="map-hud-btn" id="recenterMapBtn" title="Recenter Route">
                                <i class="bi bi-crosshair"></i>
                            </button>
                            <button type="button" class="map-hud-btn" id="toggleTrackThemeBtn" title="Toggle Night Map">
                                <i class="bi bi-moon-stars"></i>
                            </button>
                        </div>
                    </div>
                    <div class="map-hud-bottom">
                        <span class="map-hud-chip light">
                            <i class="bi bi-broadcast text-success"></i> <span id="hud_gps">Waiting for GPS...</span>
                        </span>
                    </div>
                    <canvas id="mapCanvas"></canvas>
                </div>

                <!-- Live Telemetry Strip -->
                <div class="mt-3">
                    <div class="d-flex justify-content-between align-items-center mb-1 small">
                        <span class="fw-semibold text-dark" id="liveTargetText">
                            <i class="bi bi-compass text-primary me-1"></i> Preparing route...
                        </span>
                        <span class="fw-bold text-primary" id="liveProgressPct">0%</span>
                    </div>
                    <div class="progress mb-3" style="height: 8px; border-radius: 999px;">
                        <div id="liveProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 5%;"></div>
                    </div>

                    <div class="row g-2">
                        <div class="col-6 col-md-3">
                            <div class="telemetry-tile">
                                <div class="label">ETA</div>
                                <div class="value text-primary" id="tel_eta">--</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="telemetry-tile">
                                <div class="label">Remaining</div>
                                <div class="value" id="tel_remaining">-- km</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="telemetry-tile">
                                <div class="label">Est. Speed</div>
                                <div class="value text-success" id="tel_speed">0 km/h</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="telemetry-tile">
                                <div class="label">GPS Sync</div>
                                <div class="value text-muted" id="tel_sync">Live</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trip / Driver Details Card -->
        <div class="col-lg-4 mb-4">
            <div class="card-premium p-4 border-0 shadow-sm h-100 d-flex flex-column">
                
                <!-- 1. Searching for Driver Panel -->
                <div id="searchingPanel" class="text-center py-4 flex-grow-1 d-none">
                    <div class="spinner-grow text-primary mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
                    <h5 class="brand-font text-dark mb-2">Broadcasting to Drivers...</h5>
                    <p class="text-muted small">We are sending ride requests to available online drivers nearby. Please wait.</p>
                </div>

                <!-- 2. Driver Assigned Panel -->
                <div id="assignedPanel" class="flex-grow-1 d-none">
                    <h5 class="brand-font text-dark mb-3"><i class="bi bi-person-check text-primary me-2"></i>Assigned Cab Details</h5>
                    
                    <div class="bg-light p-3 rounded-3 mb-3 border">
                        <div class="text-muted small">Driver Name:</div>
                        <h6 class="fw-bold text-dark mb-2" id="val_driver_name">N/A</h6>
                        <div class="text-muted small">Contact Number:</div>
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="fw-semibold text-dark mb-0"><i class="bi bi-telephone text-success"></i> <span id="val_driver_phone">N/A</span></h6>
                            <a href="#" id="callDriverBtn" class="btn btn-sm btn-success rounded-pill px-3 d-none">
                                <i class="bi bi-telephone-fill me-1"></i> Call
                            </a>
                        </div>
                    </div>

                    <div class="bg-light p-3 rounded-3 mb-3 border">
                        <div class="text-muted small">Vehicle Details:</div>
                        <h6 class="fw-bold text-dark mb-1" id="val_vehicle_model">N/A</h6>
                        <div class="text-muted small"><span id="val_vehicle_color">N/A</span> &bull; <strong id="val_plate_number">N/A</strong></div>
                    </div>

                    <!-- OTP Display -->
                    <div class="bg-warning bg-opacity-10 p-3 rounded-3 mb-4 border border-warning border-opacity-25" id="otpSection" style="display:none">
                        <div class="text-muted small">Ride OTP (Share with Driver):</div>
                        <h3 class="fw-bold text-warning text-center" id="val_otp" style="letter-spacing: 12px; font-size: 2.5rem;">0000</h3>
                    </div>
                </div>

                <!-- Shared Trip Parameters -->
                <div class="border-top pt-3 mt-auto">
                    <?php if (!empty($booking['ride_purpose'])): ?>
                        <div class="d-flex justify-content-between mb-2 small text-muted">
                            <span>Purpose:</span>
                            <span class="badge bg-info text-dark"><?= e($booking['ride_purpose']) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between mb-2 small text-muted">
                        <span>Pickup (A):</span>
                        <span class="fw-semibold text-dark text-end" style="max-width: 180px;"><?= e($booking['pickup_location']) ?></span>
                    </div>

                    <!-- Dynamic Stops Timeline -->
                    <div id="stopsTimeline" class="mb-2"></div>

                    <div class="d-flex justify-content-between mb-2 small text-muted">
                        <span>Drop-off:</span>
                        <span class="fw-semibold text-dark text-end" style="max-width: 180px;"><?= e($booking['drop_location']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-1 small text-muted">
                        <span>Distance:</span>
                        <span id="val_distance" class="fw-semibold text-dark"><?= e($booking['distance']) ?> km</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 small text-muted">
                        <span>Estimated Fare:</span>
                        <span id="val_estimated_fare" class="fw-bold text-primary">₹<?= number_format($booking['estimated_fare'], 2) ?></span>
                    </div>

                    <?php if ($_SESSION['role'] === 'user' && in_array($booking['status'], ['pending', 'accepted', 'ongoing'])): ?>
                        <button type="button" id="openAddStopBtn" class="btn btn-outline-warning text-dark w-100 py-2 mb-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#addStopModal">
                            <i class="bi bi-plus-circle me-1"></i> Add Stop / Friend Pickup
                        </button>
                    <?php endif; ?>

                    <?php if ($_SESSION['role'] === 'user'): ?>
                        <a href="index.php?controller=booking&action=payment&booking_id=<?= $booking['id'] ?>" id="payNowBtn" class="btn btn-success w-100 py-2.5 mb-2 fw-semibold <?= ($booking['status'] === 'completed' && $booking['payment_status'] === 'pending') ? '' : 'd-none' ?>">
                            <i class="bi bi-credit-card me-1"></i> Proceed to Payment
                        </a>
                    <?php endif; ?>

                    <!-- Cancel button -->
                    <button type="button" id="cancelTripBtn" class="btn btn-outline-danger w-100 py-2.5 d-none">
                        <i class="bi bi-x-circle me-1"></i> Cancel Ride Request
                    </button>
                </div>

            </div>
        </div>

    </div>
</div>

<?php if ($_SESSION['role'] === 'user'): ?>
<!-- Add Stop Mid-Ride Modal -->
<div class="modal fade" id="addStopModal" tabindex="-1" aria-labelledby="addStopModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-0 bg-light rounded-top-4">
                <h5 class="modal-title brand-font text-dark" id="addStopModalLabel">
                    <i class="bi bi-signpost-split text-warning me-2"></i>Add a Stop During Your Ride
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addStopMidRideForm">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <input type="hidden" name="booking_id" value="<?= $booking['id'] ?>">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Stop Location</label>
                        <select id="mid_stop_select" class="form-select form-control-custom" required>
                            <option value="" disabled selected>Loading Delhi NCR locations...</option>
                        </select>
                        <input type="hidden" name="stop_location" id="mid_stop_location">
                        <input type="hidden" name="stop_lat" id="mid_stop_lat">
                        <input type="hidden" name="stop_lng" id="mid_stop_lng">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark">Purpose of Stop</label>
                        <select name="stop_purpose" id="mid_stop_purpose" class="form-select form-control-custom">
                            <option value="quick_stop">Quick Stop (Waiting / Errand)</option>
                            <option value="friend_pickup">Friend Pickup (Pick up another rider)</option>
                            <option value="drop_off">Intermediate Drop-off</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div id="midFriendFields" class="d-none row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-dark">Friend's Name</label>
                            <input type="text" name="friend_name" id="mid_friend_name" class="form-control form-control-custom" placeholder="e.g. Rahul">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-dark">Friend's Phone</label>
                            <input type="text" name="friend_phone" id="mid_friend_phone" class="form-control form-control-custom" placeholder="e.g. 9876543210">
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold text-dark">Note for Driver (Optional)</label>
                        <input type="text" name="stop_note" id="mid_stop_note" class="form-control form-control-custom" placeholder="e.g. Wait near Gate 2 for 5 mins">
                    </div>

                    <div class="alert alert-warning small border-0 mb-0 mt-3">
                        <i class="bi bi-info-circle me-1"></i> Adding a stop adds <strong>₹<?= number_format(Booking::STOP_FEE, 0) ?></strong> plus any extra route distance to your fare.
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="saveMidStopBtn" class="btn btn-primary-custom">
                        <i class="bi bi-plus-circle me-1"></i> Add Stop
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Load canvas tracker script -->
<script src="assets/js/map.js?v=<?= @filemtime(__DIR__ . '/../../assets/js/map.js') ?: time() ?>"></script>
<script>
$(document).ready(function() {
    const bookingId = <?= $booking['id'] ?>;
    const role = "<?= $_SESSION['role'] ?>";

    // Populate Mid-Ride Add Stop dropdown with all 16 Delhi NCR locations
    const excludeVals = [<?= json_encode($booking['pickup_location']) ?>, <?= json_encode($booking['drop_location']) ?>];
    if (window.buildLocationOptionsHtml) {
        $('#mid_stop_select').html(window.buildLocationOptionsHtml('Select stop landmark', excludeVals));
    }

    // Setup coordinates parameters
    const coordinates = {
        pickup: { lat: parseFloat("<?= $booking['pickup_lat'] ?>"), lng: parseFloat("<?= $booking['pickup_lng'] ?>") },
        drop: { lat: parseFloat("<?= $booking['drop_lat'] ?>"), lng: parseFloat("<?= $booking['drop_lng'] ?>") },
        driver: <?= $driver ? json_encode(['lat' => floatval($driver['latitude']), 'lng' => floatval($driver['longitude'])]) : 'null' ?>,
        stops: <?= json_encode($stops ?? []) ?>,
        pickupName: <?= json_encode($booking['pickup_location']) ?>,
        dropName: <?= json_encode($booking['drop_location']) ?>,
        status: <?= json_encode($booking['status']) ?>
    };

    function updateStepper(status) {
        const order = ['pending', 'accepted', 'ongoing', 'completed'];
        const curIdx = order.indexOf(status);
        $('#rideStepper .ride-step').each(function() {
            const stepKey = $(this).data('step');
            const idx = order.indexOf(stepKey);
            $(this).removeClass('active done');
            if (idx < curIdx) $(this).addClass('done');
            else if (idx === curIdx) $(this).addClass('active');
        });
    }
    updateStepper(coordinates.status);

    const purposeLabels = {
        quick_stop: 'Quick Stop',
        friend_pickup: 'Friend Pickup',
        drop_off: 'Intermediate Drop',
        other: 'Other Stop'
    };

    const stopBadgeClasses = {
        pending: 'bg-secondary',
        arrived: 'bg-warning text-dark',
        completed: 'bg-success',
        skipped: 'bg-danger'
    };

    function escapeHtml(text) {
        return $('<div>').text(text || '').html();
    }

    function renderStopsTimeline(stops, maxStops) {
        const container = $('#stopsTimeline');
        if (!stops || stops.length === 0) {
            container.html('');
        } else {
            let html = '';
            stops.forEach(s => {
                const purposeLabel = purposeLabels[s.stop_purpose] || 'Stop';
                const badgeClass = stopBadgeClasses[s.status] || 'bg-secondary';
                const friendInfo = (s.stop_purpose === 'friend_pickup' && s.friend_name)
                    ? `<div class="text-muted" style="font-size:11px;"><i class="bi bi-person-plus"></i> ${escapeHtml(s.friend_name)}${s.friend_phone ? ' (' + escapeHtml(s.friend_phone) + ')' : ''}</div>`
                    : '';
                const noteInfo = s.stop_note
                    ? `<div class="text-muted fst-italic" style="font-size:11px;">"${escapeHtml(s.stop_note)}"</div>`
                    : '';
                html += `
                    <div class="bg-light border-start border-3 border-warning rounded-2 p-2 mb-2 small">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold text-dark">Stop #${s.stop_order}: ${escapeHtml(s.stop_location)}</span>
                            <span class="badge ${badgeClass}" style="font-size:10px;">${escapeHtml(s.status)}</span>
                        </div>
                        <div class="text-warning fw-semibold" style="font-size:11px;">${escapeHtml(purposeLabel)}</div>
                        ${friendInfo}
                        ${noteInfo}
                    </div>
                `;
            });
            container.html(html);
        }

        if (maxStops && stops && stops.length >= maxStops) {
            $('#openAddStopBtn').prop('disabled', true).text('Max Stops Reached');
        } else {
            $('#openAddStopBtn').prop('disabled', false).html('<i class="bi bi-plus-circle me-1"></i> Add Stop / Friend Pickup');
        }
    }

    renderStopsTimeline(coordinates.stops, <?= Booking::MAX_STOPS ?>);

    // Instantiate Canvas GPS Simulation with live telemetry hook
    let trackDark = false;
    const tracker = new MapSimulation('mapCanvas', bookingId, role, coordinates, {
        height: 420,
        onTelemetry: (t) => {
            const etaText = t.phase === 'pending' ? 'Searching' : (t.etaMin <= 0 ? 'Arriving' : t.etaMin + ' min');
            $('#hud_eta').text(etaText);
            $('#tel_eta').text(etaText);
            $('#tel_remaining').text(t.remainingKm.toFixed(1) + ' km');
            $('#tel_speed').text(t.speedKmh + ' km/h');
            $('#tel_sync').text(t.lastSyncSec <= 3 ? 'Live' : t.lastSyncSec + 's ago');
            $('#hud_gps').text(`${t.currentLat.toFixed(4)}, ${t.currentLng.toFixed(4)}`);
            $('#liveTargetText').html(`<i class="bi bi-compass text-primary me-1"></i> Heading to: <strong>${escapeHtml(t.targetLabel)}</strong>`);
            $('#liveProgressPct').text(t.progressPct + '%');
            $('#liveProgressBar').css('width', Math.max(4, t.progressPct) + '%');

            if (t.phase === 'accepted') {
                $('#liveHeadingSubtitle').text('Your driver is on the way to your pickup location.');
                $('#liveProgressBar').removeClass('bg-primary bg-success').addClass('bg-warning');
            } else if (t.phase === 'ongoing') {
                $('#liveHeadingSubtitle').text('Trip in progress — live route tracking active.');
                $('#liveProgressBar').removeClass('bg-warning bg-success').addClass('bg-primary');
            } else if (t.phase === 'completed') {
                $('#liveHeadingSubtitle').text('You have arrived at your destination.');
                $('#liveProgressBar').removeClass('bg-warning bg-primary progress-bar-animated').addClass('bg-success');
            } else {
                $('#liveHeadingSubtitle').text('Broadcasting your ride request to nearby drivers.');
            }
        }
    });

    $('#recenterMapBtn').on('click', () => tracker.recenter());
    $('#toggleTrackThemeBtn').on('click', function() {
        trackDark = !trackDark;
        tracker.setDarkMode(trackDark);
        $(this).toggleClass('active-dark', trackDark)
            .html(trackDark ? '<i class="bi bi-sun"></i>' : '<i class="bi bi-moon-stars"></i>');
    });

    // Watch status changes and update details dashboard panels
    function updateDetailsPanel() {
        $.ajax({
            url: 'index.php?controller=booking&action=status&booking_id=' + bookingId,
            method: 'GET',
            dataType: 'json',
            success: function(res) {
                console.log('Status API Response:', res);
                if (res.status === 'success') {
                    const bookingStatus = res.booking_status;
                    
                    // Update header badge status
                    let statusTxt = 'Syncing...';
                    let badgeClass = 'bg-primary';
                    if (bookingStatus === 'pending') {
                        statusTxt = 'Searching Cabs...';
                        badgeClass = 'bg-warning text-dark';
                        
                        $('#searchingPanel').removeClass('d-none');
                        $('#assignedPanel').addClass('d-none');
                        $('#otpSection').hide();
                        $('#cancelTripBtn').removeClass('d-none');
                    } else if (bookingStatus === 'accepted') {
                        statusTxt = 'Cab Arriving';
                        badgeClass = 'bg-info text-dark';
                        
                        $('#searchingPanel').addClass('d-none');
                        $('#assignedPanel').removeClass('d-none');
                        $('#otpSection').show();
                        $('#val_otp').text(res.otp);
                        $('#cancelTripBtn').removeClass('d-none');
                    } else if (bookingStatus === 'ongoing') {
                        statusTxt = 'Ride In Progress';
                        badgeClass = 'bg-primary';
                        
                        $('#searchingPanel').addClass('d-none');
                        $('#assignedPanel').removeClass('d-none');
                        $('#otpSection').hide();
                        $('#cancelTripBtn').addClass('d-none');
                    } else if (bookingStatus === 'completed') {
                        statusTxt = 'Arrived';
                        badgeClass = 'bg-success';
                        
                        if (role === 'user') {
                            if (res.payment_status === 'pending') {
                                $('#payNowBtn').removeClass('d-none');
                                window.showToast('Destination Reached', 'Trip complete. Redirecting to payment...', 'success');
                                setTimeout(() => {
                                    window.location.href = 'index.php?controller=booking&action=payment&booking_id=' + bookingId;
                                }, 1500);
                            }
                        }
                    } else if (bookingStatus === 'cancelled') {
                        statusTxt = 'Cancelled';
                        badgeClass = 'bg-danger';
                        window.showToast('Trip Cancelled', 'This ride has been cancelled.', 'danger');
                        setTimeout(() => {
                            window.location.href = 'index.php';
                        }, 2000);
                    }

                    $('#tripStatusBadge').text(statusTxt).removeClass().addClass('badge px-3 py-2 rounded-pill ' + badgeClass);
                    updateStepper(bookingStatus);

                    // Fill assigned driver info
                    if (res.driver) {
                        console.log('Updating driver info:', res.driver);
                        $('#val_driver_name').text(res.driver.name);
                        $('#val_driver_phone').text(res.driver.phone);
                        $('#callDriverBtn').attr('href', 'tel:' + res.driver.phone).removeClass('d-none');
                        $('#val_vehicle_model').text(res.driver.vehicle_model);
                        $('#val_vehicle_color').text(res.driver.color);
                        $('#val_plate_number').text(res.driver.plate_number);
                    }

                    // Update distance, fare & stops timeline dynamically
                    if (typeof res.distance !== 'undefined') {
                        $('#val_distance').text(res.distance + ' km');
                    }
                    if (typeof res.estimated_fare !== 'undefined') {
                        $('#val_estimated_fare').text('₹' + parseFloat(res.estimated_fare).toFixed(2));
                    }
                    if (Array.isArray(res.stops)) {
                        renderStopsTimeline(res.stops, res.max_stops || 3);
                    }

                    if (bookingStatus === 'completed' || bookingStatus === 'cancelled') {
                        $('#openAddStopBtn').addClass('d-none');
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Status API Error:', status, error, xhr.responseText);
            }
        });
    }

    // Run first update and poll
    updateDetailsPanel();
    const uiPoller = setInterval(updateDetailsPanel, 3000);

    // Cancel Button Action
    $('#cancelTripBtn').on('click', function() {
        if (confirm("Are you sure you want to cancel this booking request?")) {
            $.ajax({
                url: 'index.php?controller=booking&action=cancel',
                method: 'POST',
                data: {
                    booking_id: bookingId,
                    csrf_token: window.csrfToken
                },
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'success') {
                        window.showToast('Cancelled', 'Your booking request has been cancelled.', 'warning');
                        setTimeout(() => {
                            window.location.href = 'index.php';
                        }, 1000);
                    } else {
                        window.showToast('Cancel Failed', res.message, 'danger');
                    }
                }
            });
        }
    });

    // Mid-ride Add Stop modal handlers
    $('#mid_stop_select').on('change', function() {
        const opt = $(this).find('option:selected');
        $('#mid_stop_location').val(opt.val());
        $('#mid_stop_lat').val(opt.data('lat'));
        $('#mid_stop_lng').val(opt.data('lng'));
    });

    $('#mid_stop_purpose').on('change', function() {
        if ($(this).val() === 'friend_pickup') {
            $('#midFriendFields').removeClass('d-none');
        } else {
            $('#midFriendFields').addClass('d-none');
            $('#mid_friend_name, #mid_friend_phone').val('');
        }
    });

    $('#addStopMidRideForm').on('submit', function(e) {
        e.preventDefault();
        const btn = $('#saveMidStopBtn');
        btn.prop('disabled', true).text('Adding...');

        $.ajax({
            url: 'index.php?controller=booking&action=addStop',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                btn.prop('disabled', false).html('<i class="bi bi-plus-circle me-1"></i> Add Stop');
                if (res.status === 'success') {
                    window.showToast('Stop Added', res.message + ' Fare updated to ₹' + parseFloat(res.estimated_fare).toFixed(2), 'success');
                    $('#addStopModal').modal('hide');
                    $('#addStopMidRideForm')[0].reset();
                    $('#midFriendFields').addClass('d-none');
                    updateDetailsPanel();
                } else {
                    window.showToast('Cannot Add Stop', res.message, 'danger');
                }
            },
            error: function() {
                btn.prop('disabled', false).html('<i class="bi bi-plus-circle me-1"></i> Add Stop');
                window.showToast('Error', 'Unable to reach server.', 'danger');
            }
        });
    });

    // Cleanup poller on unload
    $(window).on('unload', function() {
        clearInterval(uiPoller);
        tracker.destroy();
    });
});
</script>
