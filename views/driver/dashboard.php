<!-- Smart Cab Booking System - Driver Dashboard -->
<!-- Location: views/driver/dashboard.php -->

<div class="container py-4">

    <!-- 1. Handle Unapproved Application Status -->
    <?php if ($driver['status'] === 'pending_approval'): ?>
        <div class="row">
            <div class="col-lg-8 mx-auto text-center py-5">
                <i class="bi bi-clock-history text-warning display-1"></i>
                <h3 class="brand-font text-dark mt-4">Verification Pending</h3>
                <p class="text-muted leading-relaxed">
                    Your driver registration application (License: <strong><?= e($driver['license_no']) ?></strong>) is currently undergoing administrative background checks.
                </p>
                <div class="alert alert-info border-0 rounded-3 mt-4 text-start">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <strong>What to do next?</strong> Log in to the <a href="index.php?controller=auth&action=login" class="fw-bold">Admin Panel</a> (username: <code>admin</code> / password: <code>admin123</code>) to approve your application instantly!
                </div>
            </div>
        </div>

    <!-- 2. Profile approved, check if vehicle details are missing -->
    <?php elseif (!$vehicle): ?>
        <div class="row">
            <div class="col-lg-8 mx-auto text-center py-5">
                <i class="bi bi-car-front text-muted display-1"></i>
                <h3 class="brand-font text-dark mt-4">Vehicle Profile Required</h3>
                <p class="text-muted">You must specify your vehicle type, model, and plate number before you can receive booking requests.</p>
                <a href="index.php?controller=driver&action=vehicle" class="btn btn-accent-custom px-4 py-2 mt-2">
                    <i class="bi bi-plus-circle me-1"></i> Register Vehicle Details
                </a>
            </div>
        </div>

    <!-- 3. Driver approved and vehicle loaded -->
    <?php else: ?>
        
        <!-- Welcome banner with Online toggle -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card-premium p-4 border-0 shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h4 class="brand-font text-dark mb-1">Welcome, <?= e($driver['name']) ?></h4>
                        <span class="text-muted small"><i class="bi bi-car-front-fill text-primary"></i> <?= ucfirst(e($vehicle['type'])) ?>: <?= e($vehicle['model']) ?> (<?= e($vehicle['plate_number']) ?>)</span>
                    </div>
                    
                    <?php if (!$activeBooking): ?>
                        <div class="d-flex align-items-center gap-3">
                            <span id="onlineLabel" class="fw-semibold text-muted">Offline</span>
                            <label class="switch">
                                <input type="checkbox" id="onlineToggle" <?= $driver['is_online'] ? 'checked' : '' ?>>
                                <span class="slider"></span>
                            </label>
                            <span id="onlineBadge" class="badge bg-success rounded-pill px-3 py-2" style="display: <?= $driver['is_online'] ? 'inline-block' : 'none' ?>;">
                                <span class="pulse-indicator"></span> Receiving Jobs
                            </span>
                        </div>
                    <?php else: ?>
                        <div>
                            <span class="badge bg-primary px-3 py-2 fs-6 rounded-pill"><span class="pulse-indicator"></span> Active Trip #<?= $activeBooking['id'] ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="row">
            
            <!-- Trip Panel & Maps -->
            <div class="col-lg-8 mb-4">
                
                <?php if ($activeBooking): ?>
                    <!-- Active Ride Info card & Map -->
                    <div class="card-premium p-4 border-0 shadow-sm mb-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h5 class="brand-font text-dark mb-0"><i class="bi bi-geo-alt-fill text-primary me-2"></i>Active Ride Tracking</h5>
                            <span class="badge <?= $activeBooking['status'] === 'ongoing' ? 'bg-primary' : 'bg-warning text-dark' ?> px-3 py-2 rounded-pill">
                                <span class="pulse-indicator"></span> <?= $activeBooking['status'] === 'ongoing' ? 'Heading to Drop-off' : 'En Route to Pickup' ?>
                            </span>
                        </div>

                        <!-- Turn-by-Turn style Navigation Banner -->
                        <div class="bg-dark text-white rounded-3 p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                    <i class="bi bi-sign-turn-right-fill fs-5"></i>
                                </div>
                                <div>
                                    <div class="text-white-50" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">Next Navigation Target</div>
                                    <div class="fw-bold" id="driverNavTarget">Calculating route...</div>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-warning fs-5" id="driverNavEta">-- min</div>
                                <div class="text-white-50 small" id="driverNavDist">-- km remaining</div>
                            </div>
                        </div>
                        
                        <!-- Canvas simulation with HUD -->
                        <div class="map-canvas-container mb-2">
                            <div class="map-hud-top">
                                <span class="map-hud-chip">
                                    <i class="bi bi-speedometer2 text-warning"></i> <strong id="driver_hud_speed">0</strong> km/h
                                </span>
                                <div class="d-flex gap-1">
                                    <button type="button" class="map-hud-btn" id="driverRecenterBtn" title="Recenter Route">
                                        <i class="bi bi-crosshair"></i>
                                    </button>
                                    <button type="button" class="map-hud-btn" id="driverThemeBtn" title="Toggle Night Map">
                                        <i class="bi bi-moon-stars"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="map-hud-bottom">
                                <span class="map-hud-chip light">
                                    <i class="bi bi-broadcast text-success"></i> <span id="driver_hud_gps">Broadcasting GPS...</span>
                                </span>
                            </div>
                            <canvas id="mapCanvas"></canvas>
                        </div>

                        <!-- Progress & Simulation Controls -->
                        <div class="bg-light rounded-3 border p-2.5 p-2 px-3 mb-4">
                            <div class="d-flex justify-content-between align-items-center small mb-1">
                                <span class="fw-semibold text-dark">Trip Progress</span>
                                <span class="fw-bold text-primary" id="driverProgressPct">0%</span>
                            </div>
                            <div class="progress mb-2" style="height: 7px; border-radius: 999px;">
                                <div id="driverProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" style="width: 4%;"></div>
                            </div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-1">
                                <div class="sim-control-group" role="group" aria-label="Simulation speed">
                                    <button type="button" class="sim-speed-pill active driver-speed-btn" data-speed="1">1x</button>
                                    <button type="button" class="sim-speed-pill driver-speed-btn" data-speed="2">2x</button>
                                    <button type="button" class="sim-speed-pill driver-speed-btn" data-speed="3">3x</button>
                                </div>
                                <button type="button" id="driverPauseBtn" class="sim-pause-btn">
                                    <i class="bi bi-pause-fill"></i> Pause Simulation
                                </button>
                            </div>
                        </div>
                        
                        <div class="row border-top pt-3 g-3">
                            <div class="col-md-6">
                                <span class="text-muted small d-block">Passenger Name:</span>
                                <h6 class="fw-bold text-dark mb-2"><?= e($activeBooking['user_name']) ?></h6>
                                <span class="text-muted small d-block">Contact Number:</span>
                                <div class="d-flex align-items-center gap-2">
                                    <h6 class="fw-semibold text-dark mb-0"><i class="bi bi-telephone text-success"></i> <?= e($activeBooking['user_phone']) ?></h6>
                                    <a href="tel:<?= e($activeBooking['user_phone']) ?>" class="btn btn-sm btn-success rounded-pill px-2 py-0" style="font-size: 11px;">
                                        <i class="bi bi-telephone-fill"></i> Call
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <span class="text-muted small d-block">Pickup Point (A):</span>
                                <p class="small text-dark mb-2 fw-medium"><i class="bi bi-geo-alt-fill text-success"></i> <?= e($activeBooking['pickup_location']) ?></p>
                                <span class="text-muted small d-block">Drop Point:</span>
                                <p class="small text-dark mb-0 fw-medium"><i class="bi bi-geo-alt-fill text-danger"></i> <?= e($activeBooking['drop_location']) ?></p>
                                <div class="mt-2 small text-muted">
                                    Updated Fare: <strong class="text-primary" id="driver_est_fare">₹<?= number_format($activeBooking['estimated_fare'], 2) ?></strong>
                                    &bull; Distance: <strong id="driver_est_dist"><?= e($activeBooking['distance']) ?> km</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Dynamic Intermediate Stops Section -->
                        <div id="driverStopsSection" class="border-top mt-3 pt-3 d-none">
                            <h6 class="fw-bold text-dark small mb-2">
                                <i class="bi bi-signpost-split text-warning me-1"></i>Stops / Friend Pickups
                            </h6>
                            <div id="driverStopsList"></div>
                        </div>

                        <!-- Action controls -->
                        <div class="d-flex gap-2 justify-content-end mt-4">
                            <?php if ($activeBooking['status'] === 'accepted'): ?>
                                <div class="mb-3 w-100">
                                    <label class="fw-semibold text-dark">Enter OTP from User</label>
                                    <input type="text" id="otpInput" class="form-control" placeholder="Enter 4-digit OTP" maxlength="4" style="letter-spacing: 8px; text-align: center; font-size: 1.5rem;">
                                    <button type="button" id="verifyOtpBtn" class="btn btn-primary-custom mt-2 w-100">
                                        Verify OTP
                                    </button>
                                </div>
                                <button type="button" id="arriveBtn" class="btn btn-secondary px-4 py-2.5 fw-semibold d-none">
                                    <i class="bi bi-geo"></i> Arriving...
                                </button>
                                <button type="button" id="startRideBtn" class="btn btn-success px-4 py-2.5 d-none">
                                    <i class="bi bi-play-fill"></i> Start Ride
                                </button>
                            <?php elseif ($activeBooking['status'] === 'ongoing'): ?>
                                <button type="button" id="completeBtn" class="btn btn-secondary px-4 py-2.5 fw-semibold" disabled>
                                    <i class="bi bi-flag"></i> Driving...
                                </button>
                                <button type="button" id="completeRideBtn" class="btn btn-success px-4 py-2.5 d-none">
                                    <i class="bi bi-check2-circle"></i> Complete Ride
                                </button>
                            <?php endif; ?>
                            
                            <button type="button" id="cancelRideBtn" class="btn btn-outline-danger px-4 py-2.5">
                                <i class="bi bi-x-circle"></i> Cancel Ride
                            </button>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- Welcome view / Map overview -->
                    <div class="card-premium p-4 border-0 shadow-sm text-center py-5" id="offlineScreen" style="display: <?= $driver['is_online'] ? 'none' : 'block' ?>;">
                        <i class="bi bi-shield-slash text-muted display-1"></i>
                        <h4 class="brand-font text-dark mt-4">You are currently offline</h4>
                        <p class="text-muted">Toggle the online switch above to start receiving client ride requests in your area.</p>
                    </div>

                    <div class="card-premium p-4 border-0 shadow-sm" id="onlineScreen" style="display: <?= $driver['is_online'] ? 'block' : 'none' ?>;">
                        <h5 class="brand-font text-dark mb-3"><i class="bi bi-radar text-primary me-2"></i>Incoming Booking Requests</h5>
                        
                        <div id="requestsList">
                            <?php if (empty($pendingRequests)): ?>
                                <div class="text-center py-5">
                                    <div class="spinner-border text-primary mb-3" role="status"></div>
                                    <h6 class="text-muted mb-0">Listening for bookings of type <strong><?= ucfirst(e($vehicle['type'])) ?></strong>...</h6>
                                </div>
                            <?php else: ?>
                                <?php foreach ($pendingRequests as $req): ?>
                                    <div class="card bg-white border-0 shadow-sm rounded-3 p-3 mb-3">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="fw-bold text-dark mb-0">Ride Request #<?= $req['id'] ?></h6>
                                                <small class="text-muted">Estimated Distance: <?= e($req['distance']) ?> km</small>
                                            </div>
                                            <span class="fs-5 fw-bold text-primary">₹<?= number_format($req['estimated_fare'], 2) ?></span>
                                        </div>
                                        <div class="small mb-3">
                                            <div class="mb-1"><i class="bi bi-geo-alt text-success me-1"></i><strong>Pickup:</strong> <?= e($req['pickup_location']) ?></div>
                                            <?php if (!empty($req['stops'])): ?>
                                                <?php foreach ($req['stops'] as $st): ?>
                                                    <div class="mb-1 ps-2 border-start border-2 border-warning">
                                                        <i class="bi bi-signpost-split text-warning me-1"></i>
                                                        <strong>Stop #<?= intval($st['stop_order']) ?>:</strong> <?= e($st['stop_location']) ?>
                                                        <span class="badge bg-warning text-dark ms-1" style="font-size: 10px;"><?= e(Booking::getStopPurposeLabel($st['stop_purpose'])) ?></span>
                                                        <?php if ($st['stop_purpose'] === 'friend_pickup' && !empty($st['friend_name'])): ?>
                                                            <div class="text-muted" style="font-size: 11px;">Friend: <?= e($st['friend_name']) ?><?= !empty($st['friend_phone']) ? ' (' . e($st['friend_phone']) . ')' : '' ?></div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                            <div><i class="bi bi-geo-alt text-danger me-1"></i><strong>Drop:</strong> <?= e($req['drop_location']) ?></div>
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-success btn-sm px-4 fw-bold accept-request-btn" data-id="<?= $req['id'] ?>">Accept</button>
                                            <button class="btn btn-outline-danger btn-sm px-4 fw-bold reject-request-btn" data-id="<?= $req['id'] ?>">Reject</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                <?php endif; ?>

            </div>

            <!-- Side notification log logs -->
            <div class="col-lg-4" id="notif-pane">
                <div class="card-premium p-4 border-0 shadow-sm h-100">
                    <h5 class="brand-font text-dark mb-4"><i class="bi bi-bell text-primary me-2"></i>Recent Alerts</h5>
                    
                    <div id="driverAlertsList" class="list-group list-group-flush" style="font-size: 13px;">
                        <!-- Alerts populated via AJAX -->
                        <p class="text-muted text-center py-4">No recent activity logs.</p>
                    </div>
                </div>
            </div>

        </div>

    <?php endif; ?>

</div>

<?php if ($activeBooking): ?>
    <!-- Initialize active map engine script -->
    <script src="assets/js/map.js?v=<?= @filemtime(__DIR__ . '/../../assets/js/map.js') ?: time() ?>"></script>
    <script>
        $(document).ready(function() {
            const bookingId = <?= $activeBooking['id'] ?>;
            const rideStatus = "<?= $activeBooking['status'] ?>";
            const coordinates = {
                pickup: { lat: parseFloat("<?= $activeBooking['pickup_lat'] ?>"), lng: parseFloat("<?= $activeBooking['pickup_lng'] ?>") },
                drop: { lat: parseFloat("<?= $activeBooking['drop_lat'] ?>"), lng: parseFloat("<?= $activeBooking['drop_lng'] ?>") },
                driver: { lat: parseFloat("<?= $driver['latitude'] ?>"), lng: parseFloat("<?= $driver['longitude'] ?>") },
                stops: <?= json_encode($activeBooking['stops'] ?? []) ?>,
                pickupName: <?= json_encode($activeBooking['pickup_location']) ?>,
                dropName: <?= json_encode($activeBooking['drop_location']) ?>,
                status: rideStatus
            };

            let driverDark = false;
            let driverPaused = false;
            const map = new MapSimulation('mapCanvas', bookingId, 'driver', coordinates, {
                height: 420,
                onTelemetry: (t) => {
                    $('#driverNavTarget').text(t.targetLabel);
                    $('#driverNavEta').text(t.etaMin <= 0 ? 'Arrived' : t.etaMin + ' min');
                    $('#driverNavDist').text(t.remainingKm.toFixed(1) + ' km remaining');
                    $('#driver_hud_speed').text(t.speedKmh);
                    $('#driver_hud_gps').text(`${t.currentLat.toFixed(4)}, ${t.currentLng.toFixed(4)}`);
                    $('#driverProgressPct').text(t.progressPct + '%');
                    $('#driverProgressBar').css('width', Math.max(4, t.progressPct) + '%');
                    if (t.progressPct >= 100) {
                        $('#driverProgressBar').removeClass('progress-bar-animated bg-primary').addClass('bg-success');
                    }
                }
            });

            $('#driverRecenterBtn').on('click', () => map.recenter());
            $('#driverThemeBtn').on('click', function() {
                driverDark = !driverDark;
                map.setDarkMode(driverDark);
                $(this).toggleClass('active-dark', driverDark)
                    .html(driverDark ? '<i class="bi bi-sun"></i>' : '<i class="bi bi-moon-stars"></i>');
            });

            $('.driver-speed-btn').on('click', function() {
                const spd = parseInt($(this).data('speed'), 10);
                $('.driver-speed-btn').removeClass('active');
                $(this).addClass('active');
                map.setSpeed(spd);
            });

            $('#driverPauseBtn').on('click', function() {
                driverPaused = !driverPaused;
                map.setPaused(driverPaused);
                if (driverPaused) {
                    $(this).html('<i class="bi bi-play-fill"></i> Resume Simulation').addClass('is-paused');
                } else {
                    $(this).html('<i class="bi bi-pause-fill"></i> Pause Simulation').removeClass('is-paused');
                }
            });

            const purposeLabels = {
                quick_stop: 'Quick Stop',
                friend_pickup: 'Friend Pickup',
                drop_off: 'Intermediate Drop',
                other: 'Other Stop'
            };

            const stopBadges = {
                pending: 'bg-secondary',
                arrived: 'bg-warning text-dark',
                completed: 'bg-success',
                skipped: 'bg-danger'
            };

            function escapeHtml(text) {
                return $('<div>').text(text || '').html();
            }

            function renderDriverStops(stops, currentStatus) {
                const section = $('#driverStopsSection');
                const list = $('#driverStopsList');
                if (!stops || stops.length === 0) {
                    section.addClass('d-none');
                    list.html('');
                    return;
                }
                section.removeClass('d-none');
                let html = '';
                stops.forEach(s => {
                    const purposeLabel = purposeLabels[s.stop_purpose] || 'Stop';
                    const badgeClass = stopBadges[s.status] || 'bg-secondary';
                    const friendLine = (s.stop_purpose === 'friend_pickup' && (s.friend_name || s.friend_phone))
                        ? `<div class="small text-dark mt-1"><i class="bi bi-person-plus-fill text-warning me-1"></i><strong>Friend:</strong> ${escapeHtml(s.friend_name || 'Passenger')}${s.friend_phone ? ` &bull; <a href="tel:${escapeHtml(s.friend_phone)}">${escapeHtml(s.friend_phone)}</a>` : ''}</div>`
                        : '';
                    const noteLine = s.stop_note
                        ? `<div class="small text-muted fst-italic mt-1">"${escapeHtml(s.stop_note)}"</div>`
                        : '';

                    let actions = '';
                    if (currentStatus === 'ongoing') {
                        if (s.status === 'pending') {
                            actions = `
                                <div class="d-flex gap-2 mt-2">
                                    <button type="button" class="btn btn-sm btn-warning fw-semibold driver-stop-action" data-stop-id="${s.id}" data-status="arrived">
                                        <i class="bi bi-geo-alt-fill me-1"></i>Arrived at Stop
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger driver-stop-action" data-stop-id="${s.id}" data-status="skipped">
                                        Skip
                                    </button>
                                </div>
                            `;
                        } else if (s.status === 'arrived') {
                            const doneText = s.stop_purpose === 'friend_pickup' ? 'Friend Picked Up & Continue' : 'Stop Done & Continue';
                            actions = `
                                <div class="d-flex gap-2 mt-2">
                                    <button type="button" class="btn btn-sm btn-success fw-semibold driver-stop-action" data-stop-id="${s.id}" data-status="completed">
                                        <i class="bi bi-check2-circle me-1"></i>${doneText}
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger driver-stop-action" data-stop-id="${s.id}" data-status="skipped">
                                        Skip
                                    </button>
                                </div>
                            `;
                        }
                    }

                    html += `
                        <div class="bg-light border-start border-3 border-warning rounded-2 p-2.5 p-2 mb-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-semibold text-dark small">
                                    Stop #${s.stop_order}: ${escapeHtml(s.stop_location)}
                                    <span class="badge bg-warning text-dark ms-1" style="font-size:10px;">${escapeHtml(purposeLabel)}</span>
                                </div>
                                <span class="badge ${badgeClass}" style="font-size:10px;">${escapeHtml(s.status)}</span>
                            </div>
                            ${friendLine}
                            ${noteLine}
                            ${actions}
                        </div>
                    `;
                });
                list.html(html);
            }

            renderDriverStops(coordinates.stops, rideStatus);

            function syncDriverTripDetails() {
                $.ajax({
                    url: 'index.php?controller=booking&action=status&booking_id=' + bookingId,
                    method: 'GET',
                    dataType: 'json',
                    success: function(res) {
                        if (res.status === 'success') {
                            if (typeof res.estimated_fare !== 'undefined') {
                                $('#driver_est_fare').text('₹' + parseFloat(res.estimated_fare).toFixed(2));
                            }
                            if (typeof res.distance !== 'undefined') {
                                $('#driver_est_dist').text(res.distance + ' km');
                            }
                            renderDriverStops(res.stops || [], res.booking_status);
                        }
                    }
                });
            }

            setInterval(syncDriverTripDetails, 3500);

            $(document).on('click', '.driver-stop-action', function() {
                const btn = $(this);
                const stopId = btn.data('stop-id');
                const newStatus = btn.data('status');
                btn.prop('disabled', true);

                $.ajax({
                    url: 'index.php?controller=booking&action=updateStopStatus',
                    method: 'POST',
                    data: {
                        booking_id: bookingId,
                        stop_id: stopId,
                        stop_status: newStatus,
                        csrf_token: window.csrfToken
                    },
                    dataType: 'json',
                    success: function(res) {
                        if (res.status === 'success') {
                            window.showToast('Stop Updated', res.message, 'success');
                            renderDriverStops(res.stops || [], 'ongoing');
                        } else {
                            window.showToast('Error', res.message, 'danger');
                            btn.prop('disabled', false);
                        }
                    },
                    error: function() {
                        window.showToast('Error', 'Unable to update stop status.', 'danger');
                        btn.prop('disabled', false);
                    }
                });
            });
            
            // OTP Verification
            $('#verifyOtpBtn').on('click', function() {
                const otp = $('#otpInput').val();
                console.log('Entered OTP:', otp, 'Booking ID:', <?= $activeBooking['id'] ?>); // Debug log
                if (otp.length !== 4) {
                    window.showToast('Error', 'Please enter valid 4-digit OTP', 'danger');
                    return;
                }
                
                $.ajax({
                    url: 'index.php?controller=booking&action=verifyOtp',
                    method: 'POST',
                    data: { booking_id: <?= $activeBooking['id'] ?>, otp: otp, csrf_token: window.csrfToken },
                    dataType: 'json',
                    success: function(res) {
                        console.log('OTP Verification Response:', res); // Debug log
                        if (res.status === 'success') {
                            window.showToast('Success', res.message, 'success');
                            $('#verifyOtpBtn').addClass('d-none');
                            $('#otpInput').prop('disabled', true);
                            $('#startRideBtn').removeClass('d-none');
                        } else {
                            window.showToast('Error', res.message, 'danger');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('OTP Verification Error:', status, error, xhr.responseText);
                    }
                });
            });
            
            // Start Ride Action
            $('#startRideBtn').on('click', function() {
                $.ajax({
                    url: 'index.php?controller=booking&action=start',
                    method: 'POST',
                    data: { booking_id: <?= $activeBooking['id'] ?>, csrf_token: window.csrfToken },
                    dataType: 'json',
                    success: function(res) {
                        if (res.status === 'success') {
                            window.showToast('Ride Started', 'You can now navigate to destination.', 'success');
                            setTimeout(() => window.location.reload(), 1000);
                        } else {
                            window.showToast('Error', res.message, 'danger');
                        }
                    }
                });
            });

            // Arrived at Drop
            $('#completeBtn').on('click', function() {
                $(this).addClass('d-none');
                $('#completeRideBtn').removeClass('d-none');
            });
            // Manual click fallback
            setTimeout(() => {
                $('#completeBtn').removeClass('btn-secondary').addClass('btn-success').text('Reached Destination? Tap here').prop('disabled', false);
            }, 6000); // safety fallback

            // Complete Ride Action
            $('#completeRideBtn').on('click', function() {
                $.ajax({
                    url: 'index.php?controller=booking&action=complete',
                    method: 'POST',
                    data: { booking_id: <?= $activeBooking['id'] ?>, csrf_token: window.csrfToken },
                    dataType: 'json',
                    success: function(res) {
                        if (res.status === 'success') {
                            window.showToast('Trip Complete', 'Trip finished. Redirecting to receipt.', 'success');
                            setTimeout(() => window.location.href = 'index.php?controller=driver&action=receipt&booking_id=<?= $activeBooking['id'] ?>', 1500);
                        } else {
                            window.showToast('Error', res.message, 'danger');
                        }
                    }
                });
            });

            // Cancel Ride Action
            $('#cancelRideBtn').on('click', function() {
                if (confirm("Are you sure you want to cancel this ride request? This affects your rating.")) {
                    $.ajax({
                        url: 'index.php?controller=booking&action=cancel',
                        method: 'POST',
                        data: { booking_id: <?= $activeBooking['id'] ?>, csrf_token: window.csrfToken },
                        dataType: 'json',
                        success: function(res) {
                            if (res.status === 'success') {
                                window.showToast('Cancelled', 'Ride request has been cancelled.', 'warning');
                                setTimeout(() => window.location.reload(), 1000);
                            } else {
                                window.showToast('Error', res.message, 'danger');
                            }
                        }
                    });
                }
            });
        });
    </script>
<?php elseif ($driver['status'] === 'approved' && $vehicle): ?>
    <!-- Driver Dashboard Polling Code for online status toggles & broadcast requests checks -->
    <script>
        $(document).ready(function() {
            // Online Status Toggle
            $('#onlineToggle').on('change', function() {
                const isOnline = $(this).is(':checked') ? 1 : 0;
                
                $.ajax({
                    url: 'index.php?controller=driver&action=postOnlineStatus',
                    method: 'POST',
                    data: { is_online: isOnline, csrf_token: window.csrfToken },
                    dataType: 'json',
                    success: function(res) {
                        if (res.status === 'success') {
                            window.showToast('Availability Updated', res.message, 'success');
                            if (isOnline) {
                                $('#onlineLabel').text('Online');
                                $('#onlineBadge').show();
                                $('#offlineScreen').hide();
                                $('#onlineScreen').show();
                                pollRequests();
                            } else {
                                $('#onlineLabel').text('Offline');
                                $('#onlineBadge').hide();
                                $('#offlineScreen').show();
                                $('#onlineScreen').hide();
                            }
                        } else {
                            window.showToast('Toggle Failed', res.message, 'danger');
                            $('#onlineToggle').prop('checked', !isOnline); // revert
                        }
                    },
                    error: function() {
                        window.showToast('Error', 'Unable to toggle online status.', 'danger');
                        $('#onlineToggle').prop('checked', !isOnline); // revert
                    }
                });
            });

            // Poll pending booking requests and notification list
            function pollRequests() {
                if (!$('#onlineToggle').is(':checked')) return;

                // Load logs
                $.ajax({
                    url: 'index.php?controller=driver&action=getNotifications',
                    method: 'GET',
                    dataType: 'json',
                    success: function(res) {
                        if (res.status === 'success') {
                            let html = '';
                            if (res.notifications.length === 0) {
                                html = '<p class="text-muted text-center py-4">No recent activity logs.</p>';
                            } else {
                                res.notifications.forEach(n => {
                                    html += `
                                        <div class="border-bottom py-2">
                                            <div class="fw-bold text-dark">${n.title}</div>
                                            <div class="text-muted small">${n.message}</div>
                                        </div>
                                    `;
                                });
                            }
                            $('#driverAlertsList').html(html);
                        }
                    }
                });

                // Load booking requests
                $.ajax({
                    url: 'index.php?controller=driver&action=dashboard', // fetches page dashboard logic content
                    method: 'GET',
                    success: function(data) {
                        // Find requestsList container from response
                        const list = $(data).find('#requestsList').html();
                        $('#requestsList').html(list);
                    }
                });
            }

            // Poll loop
            setInterval(pollRequests, 4000);

            // Accept and Reject Action Bindings (using Event Delegation since requests are loaded via AJAX)
            $(document).on('click', '.accept-request-btn', function() {
                const bookingId = $(this).data('id');
                const btn = $(this);
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

                $.ajax({
                    url: 'index.php?controller=booking&action=accept',
                    method: 'POST',
                    data: { booking_id: bookingId, csrf_token: window.csrfToken },
                    dataType: 'json',
                    success: function(res) {
                        if (res.status === 'success') {
                            window.showToast('Ride Accepted', 'Trip assigned. Redirecting to tracking map...', 'success');
                            setTimeout(() => window.location.reload(), 1500);
                        } else {
                            window.showToast('Failed to Accept', res.message, 'danger');
                            pollRequests(); // refresh list
                        }
                    }
                });
            });

            $(document).on('click', '.reject-request-btn', function() {
                const bookingId = $(this).data('id');
                const row = $(this).closest('.card');

                $.ajax({
                    url: 'index.php?controller=booking&action=reject',
                    method: 'POST',
                    data: { booking_id: bookingId, csrf_token: window.csrfToken },
                    dataType: 'json',
                    success: function(res) {
                        if (res.status === 'success') {
                            row.fadeOut(300, function() { $(this).remove(); });
                            window.showToast('Rejected', 'Booking request rejected.', 'warning');
                        }
                    }
                });
            });
        });
    </script>
<?php endif; ?>
