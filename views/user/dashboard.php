<!-- Smart Cab Booking System - User Dashboard (Book Ride) -->
<!-- Location: views/user/dashboard.php -->

<div class="container py-4">
    
    <?php if ($activeBooking): ?>
        <!-- Active Booking Banner -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-primary-light border-primary border-dashed rounded-3 p-4 text-center shadow-sm">
                    <i class="bi bi-clock-history text-primary fs-1 mb-2"></i>
                    <h4 class="brand-font text-dark mb-1">Active Ride Request Found</h4>
                    <p class="text-muted mb-3">You currently have a ride status: <strong><?= ucfirst(e($activeBooking['status'])) ?></strong></p>
                    <a href="index.php?controller=booking&action=tracking&booking_id=<?= $activeBooking['id'] ?>" class="btn btn-primary-custom px-4 py-2">
                        <i class="bi bi-geo-alt-fill me-2"></i> Go to Live Tracking Map
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Booking Form Panel -->
        <div class="row">
            
            <div class="col-lg-5 mb-4">
                <div class="card-premium p-4 border-0 shadow-sm h-100">
                    <h4 class="brand-font text-dark mb-4"><i class="bi bi-taxi-front text-primary me-2"></i>Request a Ride</h4>
                    
                    <form id="bookingForm">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        
                        <!-- Pick-up Location -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Pick-up Landmark (A)</label>
                            <select id="pickup_select" class="form-select form-control-custom" required>
                                <option value="" disabled selected>Loading Delhi NCR locations...</option>
                            </select>
                            <input type="hidden" name="pickup_location" id="pickup_location">
                            <input type="hidden" name="pickup_lat" id="pickup_lat">
                            <input type="hidden" name="pickup_lng" id="pickup_lng">
                        </div>

                        <!-- Intermediate Stops (Optional: Quick Stop / Friend Pickup) -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-semibold text-dark mb-0 small">
                                    <i class="bi bi-signpost-split text-warning me-1"></i>Stops in Between (Optional)
                                </label>
                                <button type="button" id="addStopBtn" class="btn btn-sm btn-outline-primary py-1 px-2">
                                    <i class="bi bi-plus-circle me-1"></i>Add Stop
                                </button>
                            </div>
                            <div id="stopsContainer"></div>
                            <input type="hidden" name="stops" id="stops_json" value="[]">
                            <div class="form-text small text-muted" style="font-size: 11px;">
                                Need a quick stop or picking up a friend on the way? Add up to 3 stops (₹<?= number_format(Booking::STOP_FEE, 0) ?>/stop).
                            </div>
                        </div>

                        <!-- Drop-off Location -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark">Drop-off Landmark (Destination)</label>
                            <select id="drop_select" class="form-select form-control-custom" required>
                                <option value="" disabled selected>Loading Delhi NCR locations...</option>
                            </select>
                            <input type="hidden" name="drop_location" id="drop_location">
                            <input type="hidden" name="drop_lat" id="drop_lat">
                            <input type="hidden" name="drop_lng" id="drop_lng">
                        </div>

                        <!-- Ride Purpose (For Tracking & Expense Bills) -->
                        <div class="mb-3">
                            <label for="ride_purpose" class="form-label fw-semibold text-dark">
                                <i class="bi bi-tag text-primary me-1"></i>Ride Purpose <span class="text-muted fw-normal small">(Optional)</span>
                            </label>
                            <input type="text" name="ride_purpose" id="ride_purpose" maxlength="150"
                                   class="form-control form-control-custom"
                                   placeholder="e.g. Office, College, Client Meeting, Hospital..."
                                   list="purposeSuggestions">
                            <datalist id="purposeSuggestions">
                                <option value="Office">
                                <option value="College">
                                <option value="Client Meeting">
                                <option value="Airport Travel">
                                <option value="Hospital">
                                <option value="Shopping">
                                <option value="Personal">
                            </datalist>
                            <div class="d-flex flex-wrap gap-1 mt-2">
                                <?php foreach (['Office', 'College', 'Client Meeting', 'Hospital', 'Shopping'] as $chip): ?>
                                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-pill purpose-chip" data-purpose="<?= e($chip) ?>" style="font-size: 11px;">
                                        <?= e($chip) ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Vehicle Type Selector -->
                        <label class="form-label fw-semibold text-dark mb-2">Select Vehicle Type</label>
                        <input type="hidden" name="vehicle_type" id="vehicle_type" value="car">
                        <div class="row g-2 mb-4">
                            <div class="col-4">
                                <div class="vehicle-card selected" data-type="car">
                                    <i class="bi bi-car-front-fill fs-2 d-block mb-1 text-primary"></i>
                                    <span class="d-block fw-bold text-dark small">Car</span>
                                    <span class="text-muted" style="font-size: 10px;">Premium Ride</span>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="vehicle-card" data-type="auto">
                                    <i class="bi bi-ev-front-fill fs-2 d-block mb-1 text-success"></i>
                                    <span class="d-block fw-bold text-dark small">Auto</span>
                                    <span class="text-muted" style="font-size: 10px;">Budget Ride</span>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="vehicle-card" data-type="bike">
                                    <i class="bi bi-bicycle fs-2 d-block mb-1 text-warning"></i>
                                    <span class="d-block fw-bold text-dark small">Bike</span>
                                    <span class="text-muted" style="font-size: 10px;">Quick Solo</span>
                                </div>
                            </div>
                        </div>

                        <!-- Estimate Display Container -->
                        <div id="fareEstimateContainer" class="card bg-light border-0 rounded-3 p-3 mb-4 d-none">
                            <h6 class="brand-font mb-3 text-dark border-bottom pb-2"><i class="bi bi-calculator me-1 text-primary"></i>Fare Breakdown</h6>
                            <div class="d-flex justify-content-between mb-1 small text-muted">
                                <span>Simulated Distance:</span>
                                <span id="est_distance" class="fw-semibold text-dark">0.0 km</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1 small text-muted">
                                <span>Base Fare Rate:</span>
                                <span id="est_base" class="fw-semibold text-dark">₹0.00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1 small text-muted">
                                <span>Rate / KM:</span>
                                <span id="est_per_km" class="fw-semibold text-dark">₹0.00</span>
                            </div>
                            <div id="est_stop_fee_row" class="d-flex justify-content-between mb-2 small text-muted d-none">
                                <span id="est_stop_fee_label">Stop Fee (0 stop):</span>
                                <span id="est_stop_fee" class="fw-semibold text-warning">₹0.00</span>
                            </div>
                            <div class="d-flex justify-content-between border-top pt-2">
                                <span class="fw-bold text-dark">Estimated Fare:</span>
                                <span id="est_total" class="fw-bold text-primary fs-5">₹0.00</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="row g-2">
                            <div class="col-6">
                                <button type="button" id="getEstimateBtn" class="btn btn-outline-secondary w-100 py-2.5 fw-semibold">
                                    <i class="bi bi-calculator me-1"></i> Calculate Fare
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="submit" id="bookCabBtn" class="btn btn-primary-custom w-100 py-2.5" disabled>
                                    <i class="bi bi-check-circle me-1"></i> Request Cab
                                </button>
                            </div>
                        </div>
                        
                    </form>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card-premium p-4 border-0 shadow-sm h-100">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div>
                            <h4 class="brand-font text-dark mb-0"><i class="bi bi-map-fill text-primary me-2"></i>Coverage Map &amp; Rates</h4>
                            <p class="text-muted small mb-0">16 Delhi NCR hubs covered. Click any pin on the map to pick Pickup &amp; Drop-off!</p>
                        </div>
                        <button type="button" id="toggleCoverageTheme" class="map-theme-toggle">
                            <i class="bi bi-moon-stars"></i> Night Map
                        </button>
                    </div>
                    
                    <!-- Grid of rates configured -->
                    <div class="row g-2 mb-3 mt-1">
                        <?php foreach ($fareRates as $rate): ?>
                            <div class="col-md-4">
                                <div class="bg-light p-2 px-3 rounded-3 text-center border">
                                    <h6 class="fw-bold text-dark brand-font mb-0 small"><?= ucfirst(e($rate['vehicle_type'])) ?></h6>
                                    <div class="text-muted" style="font-size: 11px;">Base <strong>₹<?= number_format($rate['base_fare'], 0) ?></strong> &bull; <strong>₹<?= number_format($rate['per_km_rate'], 0) ?>/km</strong></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Category Filter Pills -->
                    <div class="d-flex flex-wrap gap-1 mb-2" id="coverageCategoryFilters"></div>

                    <!-- High-DPI Interactive Coverage Map Canvas -->
                    <div class="map-canvas-container coverage-map-box">
                        <div class="map-hud-top">
                            <span class="map-hud-chip light" id="coverageHintChip">
                                <i class="bi bi-cursor-fill text-primary"></i> Click pin to set Pickup (A)
                            </span>
                            <span class="map-hud-chip" id="coverageCountChip">
                                <i class="bi bi-geo-alt-fill text-warning"></i> 16 Locations
                            </span>
                        </div>
                        <canvas id="preBookingMap"></canvas>
                    </div>

                    <!-- Live Route Summary Bar -->
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-2 border-top small">
                        <div id="coverageRouteSummary" class="text-muted">
                            <i class="bi bi-signpost-2 text-primary me-1"></i> Select pickup &amp; drop-off to preview route distance.
                        </div>
                        <div class="d-flex gap-3 text-muted" style="font-size: 11px;">
                            <span><span class="d-inline-block rounded-circle me-1" style="width:9px;height:9px;background:#10b981;"></span>Pickup (A)</span>
                            <span><span class="d-inline-block rounded-circle me-1" style="width:9px;height:9px;background:#f59e0b;"></span>Stop</span>
                            <span><span class="d-inline-block rounded-circle me-1" style="width:9px;height:9px;background:#ef4444;"></span>Drop</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    <?php endif; ?>

</div>

<!-- Script for pre-booking landmark drawing and estimate triggers -->
<script>
$(document).ready(function() {
    const MAX_STOPS = <?= Booking::MAX_STOPS ?>;

    // Populate Pickup, Drop-off & Stop dropdowns from shared locations registry
    $('#pickup_select').html(window.buildLocationOptionsHtml('Select pick-up point'));
    $('#drop_select').html(window.buildLocationOptionsHtml('Select drop-off point'));
    const stopOptionsHtml = window.buildLocationOptionsHtml('Select stop point');

    // Helper: Collect current stop entries from DOM and sync hidden #stops_json
    function collectStops() {
        const stops = [];
        $('#stopsContainer .stop-row').each(function() {
            const sel = $(this).find('.stop-select option:selected');
            const loc = sel.val() || '';
            const lat = parseFloat(sel.data('lat') || 0);
            const lng = parseFloat(sel.data('lng') || 0);
            const purpose = $(this).find('.stop-purpose').val() || 'quick_stop';
            const friend_name = $(this).find('.stop-friend-name').val()?.trim() || '';
            const friend_phone = $(this).find('.stop-friend-phone').val()?.trim() || '';
            const note = $(this).find('.stop-note').val()?.trim() || '';

            if (loc && lat && lng) {
                stops.push({ location: loc, lat, lng, purpose, friend_name, friend_phone, note });
            }
        });
        $('#stops_json').val(JSON.stringify(stops));
        return stops;
    }

    function renumberStops() {
        $('#stopsContainer .stop-row').each(function(idx) {
            $(this).find('.stop-badge-label').text(`Stop #${idx + 1}`);
        });
        $('#addStopBtn').prop('disabled', $('#stopsContainer .stop-row').length >= MAX_STOPS);
    }

    function invalidateEstimate() {
        $('#fareEstimateContainer').addClass('d-none');
        $('#bookCabBtn').prop('disabled', true);
    }

    // Add Stop Row
    $('#addStopBtn').on('click', function() {
        if ($('#stopsContainer .stop-row').length >= MAX_STOPS) {
            window.showToast('Limit Reached', `You can add up to ${MAX_STOPS} stops per ride.`, 'warning');
            return;
        }

        const idx = $('#stopsContainer .stop-row').length + 1;
        const html = `
            <div class="stop-row bg-light border rounded-3 p-2.5 mb-2 p-2">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-warning text-dark stop-badge-label">Stop #${idx}</span>
                    <button type="button" class="btn btn-sm btn-link text-danger p-0 remove-stop-btn" title="Remove Stop">
                        <i class="bi bi-x-circle-fill fs-6"></i>
                    </button>
                </div>
                <div class="mb-2">
                    <select class="form-select form-select-sm stop-select" required>
                        ${stopOptionsHtml}
                    </select>
                </div>
                <div class="mb-2">
                    <select class="form-select form-select-sm stop-purpose">
                        <option value="quick_stop">Quick Stop (Wait / Errand)</option>
                        <option value="friend_pickup">Friend Pickup (Add Passenger)</option>
                        <option value="drop_off">Intermediate Drop-off</option>
                        <option value="other">Other Stop</option>
                    </select>
                </div>
                <div class="friend-fields d-none row g-1 mb-2">
                    <div class="col-6">
                        <input type="text" class="form-control form-control-sm stop-friend-name" placeholder="Friend's Name">
                    </div>
                    <div class="col-6">
                        <input type="text" class="form-control form-control-sm stop-friend-phone" placeholder="Friend's Phone">
                    </div>
                </div>
                <input type="text" class="form-control form-control-sm stop-note" placeholder="Optional note (e.g. Wait near Gate 2)">
            </div>
        `;
        $('#stopsContainer').append(html);
        renumberStops();
        invalidateEstimate();
        collectStops();
    });

    // Remove Stop Row
    $(document).on('click', '.remove-stop-btn', function() {
        $(this).closest('.stop-row').remove();
        renumberStops();
        collectStops();
        invalidateEstimate();
        drawLocations();
    });

    // Toggle Friend Pickup fields
    $(document).on('change', '.stop-purpose', function() {
        const row = $(this).closest('.stop-row');
        if ($(this).val() === 'friend_pickup') {
            row.find('.friend-fields').removeClass('d-none');
        } else {
            row.find('.friend-fields').addClass('d-none');
            row.find('.stop-friend-name, .stop-friend-phone').val('');
        }
        collectStops();
        drawLocations();
    });

    // Stop location / details change
    $(document).on('change input', '.stop-select, .stop-friend-name, .stop-friend-phone, .stop-note', function() {
        collectStops();
        if ($(this).hasClass('stop-select')) {
            invalidateEstimate();
            drawLocations();
        }
    });

    // Keep #stops_json synced right before form submits
    $('#bookingForm').on('submit', function() {
        collectStops();
    });

    // Quick-fill Ride Purpose chips
    $('.purpose-chip').on('click', function() {
        $('#ride_purpose').val($(this).data('purpose'));
    });

    // 1. Synchronize Dropdown selection values
    function updateCoordinateInputs(type) {
        const select = $(`#${type}_select option:selected`);
        if (select.val() === "") return;
        
        $(`#${type}_location`).val(select.val());
        $(`#${type}_lat`).val(select.data('lat'));
        $(`#${type}_lng`).val(select.data('lng'));
        
        invalidateEstimate();
        drawLocations();
    }

    $('#pickup_select').on('change', () => updateCoordinateInputs('pickup'));
    $('#drop_select').on('change', () => updateCoordinateInputs('drop'));

    // 2. Manage vehicle type selection styling
    $('.vehicle-card').on('click', function() {
        $('.vehicle-card').removeClass('selected');
        $(this).addClass('selected');
        $('#vehicle_type').val($(this).data('type'));
        
        // If estimate already visible, recalculate
        if (!$('#fareEstimateContainer').hasClass('d-none')) {
            calculateEstimate();
        }
    });

    // 3. Trigger AJAX Fare Estimate
    $('#getEstimateBtn').on('click', function() {
        calculateEstimate();
    });

    function calculateEstimate() {
        const pickup_val = $('#pickup_select').val();
        const drop_val = $('#drop_select').val();

        if (!pickup_val || !drop_val) {
            window.showToast('Validation Error', 'Please select both Pick-up and Drop-off landmarks.', 'warning');
            return;
        }

        if (pickup_val === drop_val) {
            window.showToast('Validation Error', 'Pick-up and Drop-off locations cannot be identical.', 'warning');
            return;
        }

        // Validate stop rows
        let stopError = null;
        const seenStops = new Set();
        $('#stopsContainer .stop-row').each(function(idx) {
            const loc = $(this).find('.stop-select').val();
            if (!loc) {
                stopError = `Please select a landmark for Stop #${idx + 1} or remove it.`;
                return false;
            }
            if (loc === pickup_val || loc === drop_val) {
                stopError = `Stop #${idx + 1} cannot be the same as Pick-up or Drop-off location.`;
                return false;
            }
            if (seenStops.has(loc)) {
                stopError = `Duplicate stop selected: ${loc}.`;
                return false;
            }
            seenStops.add(loc);
        });

        if (stopError) {
            window.showToast('Stop Validation Error', stopError, 'warning');
            return;
        }

        const stops = collectStops();

        $.ajax({
            url: 'index.php?controller=booking&action=estimate',
            method: 'POST',
            data: {
                vehicle_type: $('#vehicle_type').val(),
                pickup_location: pickup_val,
                drop_location: drop_val,
                pickup_lat: $('#pickup_lat').val(),
                pickup_lng: $('#pickup_lng').val(),
                drop_lat: $('#drop_lat').val(),
                drop_lng: $('#drop_lng').val(),
                stops: JSON.stringify(stops)
            },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    $('#est_distance').text(res.distance + ' km');
                    $('#est_base').text('₹' + res.base_fare.toFixed(2));
                    $('#est_per_km').text('₹' + res.per_km_rate.toFixed(2));
                    if (res.stop_count > 0) {
                        $('#est_stop_fee_label').text(`Stop Fee (${res.stop_count} × ₹${res.per_stop_fee}):`);
                        $('#est_stop_fee').text('₹' + res.stop_fee.toFixed(2));
                        $('#est_stop_fee_row').removeClass('d-none');
                    } else {
                        $('#est_stop_fee_row').addClass('d-none');
                    }
                    $('#est_total').text('₹' + res.estimated_fare.toFixed(2));

                    $('#fareEstimateContainer').removeClass('d-none');
                    $('#bookCabBtn').prop('disabled', false);
                    window.showToast('Calculation Complete', 'Fare breakdown loaded.', 'success');
                } else {
                    window.showToast('Estimation Error', res.message, 'danger');
                }
            }
        });
    }

    // 4. Interactive High-DPI Coverage Map (16 Delhi NCR Locations)
    let coverageMap = null;
    let coverageDark = false;

    if (document.getElementById('preBookingMap') && window.SmartCabCoverageMap) {
        // Render category filter pills
        const filterBox = $('#coverageCategoryFilters');
        Object.keys(window.SMARTCAB_CATEGORIES).forEach(key => {
            const cat = window.SMARTCAB_CATEGORIES[key];
            const activeClass = key === 'all' ? 'active' : '';
            filterBox.append(`<button type="button" class="map-filter-chip ${activeClass}" data-category="${key}">${cat.label}</button>`);
        });

        coverageMap = new window.SmartCabCoverageMap('preBookingMap', {
            height: 390,
            onPinClick: (loc) => {
                const currentPickup = $('#pickup_select').val();
                const currentDrop = $('#drop_select').val();
                if (!currentPickup || (currentPickup && currentDrop)) {
                    $('#pickup_select').val(loc.value).trigger('change');
                    if (currentDrop === loc.value) {
                        $('#drop_select').val('');
                        $('#drop_location, #drop_lat, #drop_lng').val('');
                    }
                    window.showToast('Pickup Set', `${loc.name} selected as Pickup (A). Now click a Drop-off pin.`, 'success');
                } else if (loc.value !== currentPickup) {
                    $('#drop_select').val(loc.value).trigger('change');
                    window.showToast('Drop-off Set', `${loc.name} selected as Destination.`, 'info');
                }
            }
        });

        $(document).on('click', '.map-filter-chip', function() {
            const cat = $(this).data('category');
            $('.map-filter-chip').removeClass('active');
            $(this).addClass('active');
            coverageMap.setCategory(cat);
            const count = cat === 'all'
                ? window.SMARTCAB_LOCATIONS.length
                : window.SMARTCAB_LOCATIONS.filter(l => l.category === cat).length;
            $('#coverageCountChip').html(`<i class="bi bi-geo-alt-fill text-warning"></i> ${count} Locations`);
        });

        $('#toggleCoverageTheme').on('click', function() {
            coverageDark = !coverageDark;
            coverageMap.setDarkMode(coverageDark);
            $(this).toggleClass('dark-on', coverageDark)
                .html(coverageDark ? '<i class="bi bi-sun"></i> Light Map' : '<i class="bi bi-moon-stars"></i> Night Map');
        });
    }

    function drawLocations() {
        const pickupKey = $('#pickup_select').val();
        const dropKey = $('#drop_select').val();
        const stops = collectStops();

        if (coverageMap) {
            coverageMap.setSelection(pickupKey, dropKey, stops);
        }

        // Update floating hint chip
        if (!pickupKey) {
            $('#coverageHintChip').html('<i class="bi bi-cursor-fill text-primary"></i> Click pin to set Pickup (A)');
        } else if (!dropKey) {
            $('#coverageHintChip').html('<i class="bi bi-cursor-fill text-danger"></i> Click pin to set Drop-off');
        } else {
            $('#coverageHintChip').html('<i class="bi bi-check-circle-fill text-success"></i> Route Ready');
        }

        // Update live route summary strip
        if (pickupKey && dropKey && pickupKey !== dropKey) {
            const pLoc = window.findSmartCabLocation(pickupKey);
            const dLoc = window.findSmartCabLocation(dropKey);
            if (pLoc && dLoc) {
                const chain = [pLoc];
                stops.forEach(s => {
                    const sl = window.findSmartCabLocation(s.location);
                    if (sl) chain.push(sl);
                });
                chain.push(dLoc);
                let totalKm = 0;
                for (let i = 0; i < chain.length - 1; i++) {
                    totalKm += window.haversineKm(chain[i].lat, chain[i].lng, chain[i + 1].lat, chain[i + 1].lng);
                }
                const names = chain.map(c => `<strong>${c.shortLabel}</strong>`).join(' <i class="bi bi-arrow-right text-muted mx-1"></i> ');
                $('#coverageRouteSummary').html(`<i class="bi bi-signpost-2-fill text-primary me-1"></i> ${names} <span class="badge bg-primary ms-2">${totalKm.toFixed(1)} km</span>`);
            }
        } else {
            $('#coverageRouteSummary').html('<i class="bi bi-signpost-2 text-primary me-1"></i> Select pickup &amp; drop-off to preview route distance.');
        }
    }

    drawLocations();
});
</script>
