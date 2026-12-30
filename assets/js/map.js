// Smart Cab Booking System - Live Map Simulation Canvas Engine
// Location: assets/js/map.js

class MapSimulation {
    constructor(canvasId, bookingId, role, coordinates, options = {}) {
        this.canvas = document.getElementById(canvasId);
        if (!this.canvas) return;
        this.ctx = this.canvas.getContext('2d');
        this.bookingId = bookingId;
        this.role = role; // 'user' or 'driver'
        this.options = options || {};
        this.onTelemetry = typeof this.options.onTelemetry === 'function' ? this.options.onTelemetry : null;

        // Coordinates: pickup {lat, lng}, drop {lat, lng}, driver {lat, lng}, stops []
        this.pickup = { lat: parseFloat(coordinates.pickup.lat), lng: parseFloat(coordinates.pickup.lng) };
        this.drop = { lat: parseFloat(coordinates.drop.lat), lng: parseFloat(coordinates.drop.lng) };
        this.driver = coordinates.driver
            ? { lat: parseFloat(coordinates.driver.lat), lng: parseFloat(coordinates.driver.lng) }
            : { lat: this.pickup.lat + 0.012, lng: this.pickup.lng - 0.014 };
        this.initialDriver = { ...this.driver };

        this.pickupName = coordinates.pickupName || 'Pickup Point';
        this.dropName = coordinates.dropName || 'Drop-off Point';
        this.stops = Array.isArray(coordinates.stops) ? coordinates.stops : [];
        this.lastStopsSignature = JSON.stringify(this.stops.map(s => [s.id, s.stop_lat, s.stop_lng, s.status]));

        this.status = coordinates.status || 'pending';
        this.routeGpsPoints = [];
        this.routeLegMeta = []; // tracks which stop/destination each segment heads to
        this.currentStep = 0;
        this.totalRouteKm = 0;

        // Smooth interpolation state for customer view
        this.renderDriver = { ...this.driver };
        this.targetDriver = { ...this.driver };
        this.trailPoints = [{ ...this.driver }];
        this.cabHeading = 0;

        // UI & Simulation Controls
        this.darkMode = false;
        this.simPaused = false;
        this.simSpeed = 1; // 1x, 2x, 3x
        this.arrivedPickupNotified = false;
        this.arrivedDropNotified = false;
        this.animPhase = 0;
        this.lastSyncAt = Date.now();
        this.zoomFactor = 1;

        // Fixed bounds computed from route points (prevents map jitter while driver moves)
        this.bounds = this.computeFixedBounds();

        // Dimensions (updated in resizeCanvas before grid generation)
        this.width = 600;
        this.height = 420;
        this.roads = [];

        this.resizeCanvas();
        window.addEventListener('resize', () => this.resizeCanvas());

        // Pre-build initial route if needed
        this.rebuildRouteForStatus(true);

        // Start animation frame loop for smooth movement, pulse rings, dashed flow
        this.rafId = null;
        this.startRenderLoop();

        // Start polling/simulation loop
        this.initLoop();
    }

    computeFixedBounds() {
        const points = [this.pickup, this.drop, this.initialDriver];
        this.stops.forEach(s => {
            const slat = parseFloat(s.stop_lat ?? s.lat ?? 0);
            const slng = parseFloat(s.stop_lng ?? s.lng ?? 0);
            if (slat && slng) {
                points.push({ lat: slat, lng: slng });
            }
        });

        const lats = points.map(p => p.lat);
        const lngs = points.map(p => p.lng);
        const rawLatSpan = Math.max(Math.max(...lats) - Math.min(...lats), 0.02);
        const rawLngSpan = Math.max(Math.max(...lngs) - Math.min(...lngs), 0.02);
        const padLat = rawLatSpan * 0.28;
        const padLng = rawLngSpan * 0.24;

        return {
            minLat: Math.min(...lats) - padLat,
            maxLat: Math.max(...lats) + padLat,
            minLng: Math.min(...lngs) - padLng,
            maxLng: Math.max(...lngs) + padLng
        };
    }

    resizeCanvas() {
        const container = this.canvas.parentElement;
        const w = Math.max(container.clientWidth || 600, 280);
        const h = this.options.height || 420;
        const dpr = window.devicePixelRatio || 1;
        this.width = w;
        this.height = h;
        this.canvas.width = Math.round(w * dpr);
        this.canvas.height = Math.round(h * dpr);
        this.canvas.style.width = w + 'px';
        this.canvas.style.height = h + 'px';
        this.ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        // Generate street grid AFTER width/height are accurately set
        this.generateCityGrid();
        this.draw();
    }

    generateCityGrid() {
        this.roads = [];
        const w = this.width;
        const h = this.height;

        // Secondary grid streets
        for (let x = 36; x < w; x += 68) {
            this.roads.push({ x1: x, y1: 0, x2: x, y2: h, type: 'minor' });
        }
        for (let y = 36; y < h; y += 64) {
            this.roads.push({ x1: 0, y1: y, x2: w, y2: y, type: 'minor' });
        }

        // Major arterial roads
        for (let x = 90; x < w; x += 170) {
            this.roads.push({ x1: x, y1: 0, x2: x, y2: h, type: 'major' });
        }
        for (let y = 84; y < h; y += 140) {
            this.roads.push({ x1: 0, y1: y, x2: w, y2: y, type: 'major' });
        }
    }

    setDarkMode(enabled) {
        this.darkMode = !!enabled;
        this.draw();
    }

    setPaused(paused) {
        this.simPaused = !!paused;
    }

    setSpeed(speed) {
        const s = Number(speed);
        if ([1, 2, 3].includes(s)) {
            this.simSpeed = s;
        }
    }

    recenter() {
        this.bounds = this.computeFixedBounds();
        this.draw();
    }

    // Distance in km between two GPS points
    gpsDistKm(a, b) {
        const dLat = b.lat - a.lat;
        const dLng = b.lng - a.lng;
        return Math.sqrt(dLat * dLat + dLng * dLng) * 111.32;
    }

    // Convert GPS coordinates to local Canvas pixels using stable bounds
    gpsToPixel(lat, lng) {
        const b = this.bounds;
        const padX = 54;
        const padY = 50;
        const x = ((lng - b.minLng) / (b.maxLng - b.minLng)) * (this.width - padX * 2) + padX;
        const y = this.height - (((lat - b.minLat) / (b.maxLat - b.minLat)) * (this.height - padY * 2) + padY);
        return { x, y };
    }

    // Generate smooth curved-corner GPS waypoints between two points
    generateGpsLeg(startGps, endGps, steps = 40) {
        const pts = [];
        // Slight L-bend to mimic real city road turn
        const mid = { lat: startGps.lat, lng: endGps.lng };
        const leg1Km = this.gpsDistKm(startGps, mid);
        const leg2Km = this.gpsDistKm(mid, endGps);
        const total = Math.max(leg1Km + leg2Km, 0.0001);
        const s1 = Math.max(6, Math.round(steps * (leg1Km / total)));
        const s2 = Math.max(6, steps - s1);

        for (let i = 0; i <= s1; i++) {
            const t = i / s1;
            pts.push({
                lat: startGps.lat + (mid.lat - startGps.lat) * t,
                lng: startGps.lng + (mid.lng - startGps.lng) * t
            });
        }
        for (let i = 1; i <= s2; i++) {
            const t = i / s2;
            pts.push({
                lat: mid.lat + (endGps.lat - mid.lat) * t,
                lng: mid.lng + (endGps.lng - mid.lng) * t
            });
        }
        return pts;
    }

    // Build GPS route & leg metadata for current status
    rebuildRouteForStatus(resetStep = false) {
        const activeStops = this.stops.filter(s => s.status !== 'skipped');
        let waypoints = [];

        if (this.status === 'accepted') {
            waypoints = [
                { lat: this.driver.lat, lng: this.driver.lng, label: 'Driver' },
                { lat: this.pickup.lat, lng: this.pickup.lng, label: this.pickupName }
            ];
        } else if (this.status === 'ongoing') {
            waypoints = [{ lat: this.pickup.lat, lng: this.pickup.lng, label: this.pickupName }];
            activeStops.forEach(s => {
                waypoints.push({
                    lat: parseFloat(s.stop_lat),
                    lng: parseFloat(s.stop_lng),
                    label: `Stop #${s.stop_order}: ${s.stop_location}`,
                    stopStatus: s.status
                });
            });
            waypoints.push({ lat: this.drop.lat, lng: this.drop.lng, label: this.dropName });
        } else {
            waypoints = [{ lat: this.pickup.lat, lng: this.pickup.lng, label: this.pickupName }];
            activeStops.forEach(s => {
                waypoints.push({
                    lat: parseFloat(s.stop_lat),
                    lng: parseFloat(s.stop_lng),
                    label: `Stop #${s.stop_order}: ${s.stop_location}`
                });
            });
            waypoints.push({ lat: this.drop.lat, lng: this.drop.lng, label: this.dropName });
        }

        let allPts = [];
        let meta = [];
        let totalKm = 0;

        for (let i = 0; i < waypoints.length - 1; i++) {
            const legPts = this.generateGpsLeg(waypoints[i], waypoints[i + 1], this.status === 'accepted' ? 34 : 38);
            const slice = i === 0 ? legPts : legPts.slice(1);
            slice.forEach(() => meta.push(waypoints[i + 1].label));
            allPts = allPts.concat(slice);
            totalKm += this.gpsDistKm(waypoints[i], waypoints[i + 1]);
        }

        this.routeGpsPoints = allPts;
        this.routeLegMeta = meta;
        this.totalRouteKm = Math.max(totalKm, 0.5);

        if (resetStep) {
            this.currentStep = 0;
            if (this.status === 'accepted') this.arrivedPickupNotified = false;
            if (this.status === 'ongoing') this.arrivedDropNotified = false;
        } else if (this.currentStep >= this.routeGpsPoints.length) {
            this.currentStep = Math.max(0, this.routeGpsPoints.length - 1);
        }
    }

    // Estimate progress & ETA for both user and driver views
    getTelemetry() {
        const activeStops = this.stops.filter(s => s.status !== 'skipped' && s.status !== 'completed');
        let phase = this.status;
        let targetLabel = this.dropName;
        let totalKm = this.totalRouteKm || this.gpsDistKm(this.pickup, this.drop);
        let remainingKm = 0;
        let progressPct = 0;

        const cabPos = this.role === 'user' ? this.renderDriver : this.driver;

        if (this.status === 'pending') {
            targetLabel = 'Finding nearest cab...';
            remainingKm = this.gpsDistKm(this.pickup, this.drop);
            progressPct = 5;
        } else if (this.status === 'accepted') {
            targetLabel = 'Pickup: ' + this.pickupName;
            totalKm = Math.max(this.gpsDistKm(this.initialDriver, this.pickup), 0.5);
            remainingKm = this.gpsDistKm(cabPos, this.pickup);
            if (this.role === 'driver' && this.routeGpsPoints.length > 1) {
                progressPct = Math.min(100, Math.round((this.currentStep / (this.routeGpsPoints.length - 1)) * 100));
            } else {
                progressPct = Math.max(0, Math.min(100, Math.round((1 - remainingKm / totalKm) * 100)));
            }
        } else if (this.status === 'ongoing') {
            if (activeStops.length > 0) {
                targetLabel = `Stop #${activeStops[0].stop_order}: ${activeStops[0].stop_location}`;
            } else {
                targetLabel = 'Drop-off: ' + this.dropName;
            }
            remainingKm = this.gpsDistKm(cabPos, this.drop);
            if (activeStops.length > 0) {
                remainingKm = this.gpsDistKm(cabPos, { lat: parseFloat(activeStops[0].stop_lat), lng: parseFloat(activeStops[0].stop_lng) });
                for (let i = 0; i < activeStops.length - 1; i++) {
                    remainingKm += this.gpsDistKm(
                        { lat: parseFloat(activeStops[i].stop_lat), lng: parseFloat(activeStops[i].stop_lng) },
                        { lat: parseFloat(activeStops[i + 1].stop_lat), lng: parseFloat(activeStops[i + 1].stop_lng) }
                    );
                }
                const last = activeStops[activeStops.length - 1];
                remainingKm += this.gpsDistKm({ lat: parseFloat(last.stop_lat), lng: parseFloat(last.stop_lng) }, this.drop);
            }

            if (this.role === 'driver' && this.routeGpsPoints.length > 1) {
                progressPct = Math.min(100, Math.round((this.currentStep / (this.routeGpsPoints.length - 1)) * 100));
            } else {
                progressPct = Math.max(0, Math.min(100, Math.round((1 - Math.min(remainingKm, totalKm) / totalKm) * 100)));
            }
        } else if (this.status === 'completed') {
            targetLabel = 'Trip Completed';
            remainingKm = 0;
            progressPct = 100;
        }

        // Simulated city speed ~28-36 km/h when moving
        const isMoving = (this.status === 'accepted' || this.status === 'ongoing') && !this.simPaused && progressPct < 100;
        const speedKmh = isMoving ? Math.round((30 + Math.sin(this.animPhase * 0.4) * 5) * (this.role === 'driver' ? Math.min(this.simSpeed, 2) : 1)) : 0;
        const etaMin = remainingKm <= 0.08 ? 0 : Math.max(1, Math.ceil((remainingKm / 30) * 60));

        return {
            phase,
            targetLabel,
            totalKm: Number(totalKm.toFixed(2)),
            remainingKm: Number(Math.max(0, remainingKm).toFixed(2)),
            progressPct,
            etaMin,
            speedKmh,
            currentLat: Number(cabPos.lat.toFixed(5)),
            currentLng: Number(cabPos.lng.toFixed(5)),
            paused: this.simPaused,
            lastSyncSec: Math.max(0, Math.floor((Date.now() - this.lastSyncAt) / 1000))
        };
    }

    startRenderLoop() {
        const tick = () => {
            this.animPhase += 0.045;

            // Smooth interpolation for customer view so cab glides smoothly between GPS polls
            if (this.role === 'user') {
                const dx = this.targetDriver.lng - this.renderDriver.lng;
                const dy = this.targetDriver.lat - this.renderDriver.lat;
                if (Math.hypot(dx, dy) > 0.00001) {
                    const pNow = this.gpsToPixel(this.renderDriver.lat, this.renderDriver.lng);
                    const pTgt = this.gpsToPixel(this.targetDriver.lat, this.targetDriver.lng);
                    this.cabHeading = Math.atan2(pTgt.y - pNow.y, pTgt.x - pNow.x);
                    this.renderDriver.lat += dy * 0.08;
                    this.renderDriver.lng += dx * 0.08;
                }
            } else {
                const dx = this.driver.lng - this.renderDriver.lng;
                const dy = this.driver.lat - this.renderDriver.lat;
                if (Math.hypot(dx, dy) > 0.00001) {
                    const pNow = this.gpsToPixel(this.renderDriver.lat, this.renderDriver.lng);
                    const pTgt = this.gpsToPixel(this.driver.lat, this.driver.lng);
                    this.cabHeading = Math.atan2(pTgt.y - pNow.y, pTgt.x - pNow.x);
                    this.renderDriver.lat += dy * 0.25;
                    this.renderDriver.lng += dx * 0.25;
                }
            }

            this.draw();
            this.rafId = requestAnimationFrame(tick);
        };
        this.rafId = requestAnimationFrame(tick);
    }

    draw() {
        const ctx = this.ctx;
        if (!ctx) return;
        const w = this.width;
        const h = this.height;
        const dark = this.darkMode;

        // 1. Background land color
        ctx.fillStyle = dark ? '#0f172a' : '#eef2f6';
        ctx.fillRect(0, 0, w, h);

        // City blocks subtly shaded
        ctx.fillStyle = dark ? 'rgba(30, 41, 59, 0.55)' : 'rgba(226, 232, 240, 0.45)';
        for (let bx = 46; bx < w - 30; bx += 68) {
            for (let by = 46; by < h - 30; by += 64) {
                ctx.fillRect(bx, by, 48, 44);
            }
        }

        // Green parks for visual depth
        ctx.fillStyle = dark ? 'rgba(16, 185, 129, 0.14)' : '#d4edd9';
        ctx.beginPath();
        ctx.roundRect(w * 0.08, h * 0.12, 92, 66, 18);
        ctx.roundRect(w * 0.72, h * 0.68, 110, 72, 22);
        ctx.fill();

        // Stylized river ribbon on right-east edge if wide enough
        ctx.save();
        ctx.strokeStyle = dark ? 'rgba(56,189,248,0.18)' : '#cfeafa';
        ctx.lineWidth = 18;
        ctx.lineCap = 'round';
        ctx.beginPath();
        ctx.moveTo(w * 0.88, -10);
        ctx.bezierCurveTo(w * 0.80, h * 0.35, w * 0.94, h * 0.65, w * 0.84, h + 10);
        ctx.stroke();
        ctx.restore();

        // 2. Streets grid (minor then major)
        if (this.roads) {
            this.roads.forEach(road => {
                if (road.type !== 'minor') return;
                ctx.lineWidth = 6;
                ctx.strokeStyle = dark ? '#1e293b' : '#f8fafc';
                ctx.beginPath();
                ctx.moveTo(road.x1, road.y1);
                ctx.lineTo(road.x2, road.y2);
                ctx.stroke();
            });

            this.roads.forEach(road => {
                if (road.type !== 'major') return;
                ctx.lineWidth = 12;
                ctx.strokeStyle = dark ? '#334155' : '#ffffff';
                ctx.beginPath();
                ctx.moveTo(road.x1, road.y1);
                ctx.lineTo(road.x2, road.y2);
                ctx.stroke();

                // Centerline dashes
                ctx.lineWidth = 1.2;
                ctx.strokeStyle = dark ? '#64748b' : '#fde047';
                ctx.setLineDash([7, 9]);
                ctx.beginPath();
                ctx.moveTo(road.x1, road.y1);
                ctx.lineTo(road.x2, road.y2);
                ctx.stroke();
                ctx.setLineDash([]);
            });
        }

        // 3. Draw nearby context landmarks from shared registry if loaded
        if (Array.isArray(window.SMARTCAB_LOCATIONS)) {
            ctx.save();
            window.SMARTCAB_LOCATIONS.forEach(loc => {
                const p = this.gpsToPixel(loc.lat, loc.lng);
                if (p.x < 12 || p.x > w - 12 || p.y < 12 || p.y > h - 12) return;
                // Skip exact pickup/drop to avoid double label clutter
                if (this.gpsDistKm({ lat: loc.lat, lng: loc.lng }, this.pickup) < 0.05) return;
                if (this.gpsDistKm({ lat: loc.lat, lng: loc.lng }, this.drop) < 0.05) return;
                ctx.beginPath();
                ctx.arc(p.x, p.y, 3.5, 0, Math.PI * 2);
                ctx.fillStyle = dark ? 'rgba(148,163,184,0.45)' : 'rgba(100,116,139,0.42)';
                ctx.fill();
                ctx.font = '600 9px Inter, sans-serif';
                ctx.fillStyle = dark ? 'rgba(203,213,225,0.5)' : 'rgba(71,85,105,0.55)';
                ctx.textAlign = 'center';
                ctx.fillText(loc.shortLabel, p.x, p.y + 11);
            });
            ctx.restore();
        }

        const pickupPixel = this.gpsToPixel(this.pickup.lat, this.pickup.lng);
        const dropPixel = this.gpsToPixel(this.drop.lat, this.drop.lng);
        const cabPixel = this.gpsToPixel(this.renderDriver.lat, this.renderDriver.lng);

        // 4. Draw Route lines
        if (this.routeGpsPoints.length > 1) {
            // Casing glow
            ctx.save();
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';

            if (this.status === 'pending') {
                // Animated searching radar ring at pickup
                const pulse1 = (this.animPhase * 18) % 62;
                const pulse2 = ((this.animPhase * 18) + 31) % 62;
                [pulse1, pulse2].forEach(r => {
                    ctx.beginPath();
                    ctx.arc(pickupPixel.x, pickupPixel.y, r + 8, 0, Math.PI * 2);
                    ctx.strokeStyle = `rgba(37, 99, 235, ${Math.max(0, 0.55 - r / 68)})`;
                    ctx.lineWidth = 2.5;
                    ctx.stroke();
                });

                // Dashed planned preview route
                ctx.strokeStyle = '#60a5fa';
                ctx.lineWidth = 4;
                ctx.setLineDash([8, 6]);
                ctx.lineDashOffset = -this.animPhase * 14;
                ctx.beginPath();
                this.routeGpsPoints.forEach((pt, idx) => {
                    const p = this.gpsToPixel(pt.lat, pt.lng);
                    if (idx === 0) ctx.moveTo(p.x, p.y);
                    else ctx.lineTo(p.x, p.y);
                });
                ctx.stroke();
                ctx.setLineDash([]);
            } else {
                const routeColor = this.status === 'accepted' ? '#f59e0b' : '#2563eb';
                const glowColor = this.status === 'accepted' ? 'rgba(245,158,11,0.22)' : 'rgba(37,99,235,0.22)';

                // Draw route glow under entire path
                ctx.strokeStyle = glowColor;
                ctx.lineWidth = 10;
                ctx.beginPath();
                this.routeGpsPoints.forEach((pt, idx) => {
                    const p = this.gpsToPixel(pt.lat, pt.lng);
                    if (idx === 0) ctx.moveTo(p.x, p.y);
                    else ctx.lineTo(p.x, p.y);
                });
                ctx.stroke();

                // Draw completed trail behind driver (green/solid)
                if (this.trailPoints.length > 1) {
                    ctx.strokeStyle = '#10b981';
                    ctx.lineWidth = 5;
                    ctx.beginPath();
                    this.trailPoints.forEach((pt, idx) => {
                        const p = this.gpsToPixel(pt.lat, pt.lng);
                        if (idx === 0) ctx.moveTo(p.x, p.y);
                        else ctx.lineTo(p.x, p.y);
                    });
                    ctx.stroke();
                }

                // Draw active route line ahead with animated marching dash
                ctx.strokeStyle = routeColor;
                ctx.lineWidth = 4.5;
                ctx.beginPath();
                this.routeGpsPoints.forEach((pt, idx) => {
                    const p = this.gpsToPixel(pt.lat, pt.lng);
                    if (idx === 0) ctx.moveTo(p.x, p.y);
                    else ctx.lineTo(p.x, p.y);
                });
                ctx.stroke();

                // Animated directional flow highlight
                ctx.strokeStyle = 'rgba(255,255,255,0.75)';
                ctx.lineWidth = 2;
                ctx.setLineDash([6, 18]);
                ctx.lineDashOffset = -this.animPhase * 22;
                ctx.beginPath();
                this.routeGpsPoints.forEach((pt, idx) => {
                    const p = this.gpsToPixel(pt.lat, pt.lng);
                    if (idx === 0) ctx.moveTo(p.x, p.y);
                    else ctx.lineTo(p.x, p.y);
                });
                ctx.stroke();
                ctx.setLineDash([]);
            }
            ctx.restore();
        }

        // 5. Draw Markers
        this.drawPin(pickupPixel.x, pickupPixel.y, '#10b981', 'A', this.pickupName);

        this.stops.forEach(s => {
            const sp = this.gpsToPixel(parseFloat(s.stop_lat), parseFloat(s.stop_lng));
            let pinColor = '#f59e0b';
            if (s.status === 'completed') pinColor = '#10b981';
            if (s.status === 'skipped') pinColor = '#94a3b8';
            this.drawPin(sp.x, sp.y, pinColor, 'S' + s.stop_order, s.stop_location);
        });

        const dropLabel = this.stops.length > 0 ? String.fromCharCode(66 + this.stops.length) : 'B';
        this.drawPin(dropPixel.x, dropPixel.y, '#ef4444', dropLabel, this.dropName);

        // 6. Draw animated Cab indicator when assigned
        if (this.status !== 'pending' || this.role === 'driver') {
            this.drawCab(cabPixel.x, cabPixel.y, this.cabHeading);
        }

        // 7. Compass rose in bottom-right
        ctx.save();
        ctx.fillStyle = dark ? 'rgba(15,23,42,0.75)' : 'rgba(255,255,255,0.88)';
        ctx.beginPath();
        ctx.arc(w - 26, h - 26, 14, 0, Math.PI * 2);
        ctx.fill();
        ctx.strokeStyle = dark ? '#475569' : '#cbd5e1';
        ctx.lineWidth = 1;
        ctx.stroke();
        ctx.fillStyle = '#ef4444';
        ctx.font = 'bold 10px Outfit, sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('N', w - 26, h - 26);
        ctx.restore();
    }

    drawPin(x, y, color, label, caption) {
        const ctx = this.ctx;
        ctx.save();

        // Ground shadow
        ctx.beginPath();
        ctx.ellipse(x, y + 1, 7, 3, 0, 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(0,0,0,0.22)';
        ctx.fill();

        // Pin tail
        ctx.beginPath();
        ctx.moveTo(x, y);
        ctx.lineTo(x - 6, y - 10);
        ctx.lineTo(x + 6, y - 10);
        ctx.closePath();
        ctx.fillStyle = color;
        ctx.fill();

        // Pin head
        ctx.beginPath();
        ctx.arc(x, y - 16, 11, 0, Math.PI * 2);
        ctx.fillStyle = color;
        ctx.fill();
        ctx.strokeStyle = '#ffffff';
        ctx.lineWidth = 2.5;
        ctx.stroke();

        // Label inside pin
        ctx.fillStyle = '#ffffff';
        ctx.font = 'bold 10px Inter, sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(label, x, y - 15.5);

        // Clean pill caption below pin
        if (caption) {
            const shortCap = caption.length > 20 ? caption.substring(0, 19) + '…' : caption;
            ctx.font = 'bold 9.5px Inter, sans-serif';
            const tw = ctx.measureText(shortCap).width + 10;
            ctx.fillStyle = this.darkMode ? 'rgba(15,23,42,0.88)' : 'rgba(255,255,255,0.94)';
            ctx.beginPath();
            ctx.roundRect(x - tw / 2, y + 6, tw, 16, 6);
            ctx.fill();
            ctx.strokeStyle = this.darkMode ? 'rgba(255,255,255,0.18)' : 'rgba(15,23,42,0.12)';
            ctx.lineWidth = 1;
            ctx.stroke();
            ctx.fillStyle = this.darkMode ? '#f1f5f9' : '#1e293b';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(shortCap, x, y + 14);
        }

        ctx.restore();
    }

    drawCab(x, y, headingRad = 0) {
        const ctx = this.ctx;
        ctx.save();

        // Pulsing live GPS halo
        const haloR = 14 + Math.sin(this.animPhase * 2) * 5;
        ctx.beginPath();
        ctx.arc(x, y, haloR, 0, Math.PI * 2);
        ctx.fillStyle = this.status === 'accepted' ? 'rgba(245,158,11,0.22)' : 'rgba(37,99,235,0.22)';
        ctx.fill();

        ctx.translate(x, y);
        ctx.rotate(headingRad);

        // Drop shadow
        ctx.fillStyle = 'rgba(0,0,0,0.26)';
        ctx.beginPath();
        ctx.roundRect(-13, -7, 26, 16, 5);
        ctx.fill();

        // Car body (Yellow Taxi)
        ctx.fillStyle = '#f59e0b';
        ctx.beginPath();
        ctx.roundRect(-12, -8, 24, 16, 5);
        ctx.fill();
        ctx.lineWidth = 1.8;
        ctx.strokeStyle = '#1e293b';
        ctx.stroke();

        // Windshield
        ctx.fillStyle = '#38bdf8';
        ctx.beginPath();
        ctx.roundRect(2, -5.5, 6, 11, 2);
        ctx.fill();

        // Rear window
        ctx.fillStyle = '#0ea5e9';
        ctx.beginPath();
        ctx.roundRect(-9, -5, 4, 10, 1.5);
        ctx.fill();

        // Headlights glow
        ctx.fillStyle = '#fef9c3';
        ctx.beginPath();
        ctx.arc(11.5, -4.5, 1.8, 0, Math.PI * 2);
        ctx.arc(11.5, 4.5, 1.8, 0, Math.PI * 2);
        ctx.fill();

        // Roof TAXI light
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(-3.5, -2.5, 4.5, 5);
        ctx.strokeStyle = '#1e293b';
        ctx.lineWidth = 0.8;
        ctx.strokeRect(-3.5, -2.5, 4.5, 5);

        ctx.restore();
    }

    emitTelemetry() {
        if (this.onTelemetry) {
            this.onTelemetry(this.getTelemetry());
        }
    }

    initLoop() {
        const checkInterval = 2000;

        const updateStatus = () => {
            $.ajax({
                url: 'index.php?controller=booking&action=status&booking_id=' + this.bookingId,
                method: 'GET',
                dataType: 'json',
                success: (res) => {
                    if (res.status === 'success') {
                        this.lastSyncAt = Date.now();
                        const newStatus = res.booking_status;
                        const driverLoc = res.driver;
                        const newStops = Array.isArray(res.stops) ? res.stops : [];
                        const newSig = JSON.stringify(newStops.map(s => [s.id, s.stop_lat, s.stop_lng, s.status]));
                        const stopsChanged = newSig !== this.lastStopsSignature;

                        if (stopsChanged) {
                            this.stops = newStops;
                            this.lastStopsSignature = newSig;
                            this.bounds = this.computeFixedBounds();
                        }

                        if (newStatus !== this.status || (stopsChanged && (this.status === 'ongoing' || this.status === 'pending'))) {
                            const statusChanged = newStatus !== this.status;
                            this.status = newStatus;
                            if (statusChanged && driverLoc && this.role === 'user') {
                                this.trailPoints = [{ lat: parseFloat(driverLoc.latitude), lng: parseFloat(driverLoc.longitude) }];
                            }
                            this.rebuildRouteForStatus(statusChanged);
                        }

                        // For User Role: smoothly glide to latest DB driver coordinates
                        if (this.role === 'user' && driverLoc) {
                            const nextPos = { lat: parseFloat(driverLoc.latitude), lng: parseFloat(driverLoc.longitude) };
                            this.driver = nextPos;
                            this.targetDriver = nextPos;

                            const lastTrail = this.trailPoints[this.trailPoints.length - 1];
                            if (!lastTrail || this.gpsDistKm(lastTrail, nextPos) > 0.05) {
                                this.trailPoints.push({ ...nextPos });
                                if (this.trailPoints.length > 200) this.trailPoints.shift();
                            }

                            if (this.status === 'completed') {
                                window.location.href = 'index.php?controller=booking&action=payment&booking_id=' + this.bookingId;
                                return;
                            } else if (this.status === 'cancelled') {
                                if (window.showToast) window.showToast('Trip Cancelled', 'The driver has cancelled the trip.', 'danger');
                                setTimeout(() => window.location.href = 'index.php', 2000);
                                return;
                            }
                        }

                        this.emitTelemetry();
                    }
                }
            });
        };

        updateStatus();
        this.statusPoller = setInterval(updateStatus, checkInterval);

        // Emit telemetry smoothly every 1s for live sync age & ETA updates
        this.telemetryTicker = setInterval(() => this.emitTelemetry(), 1000);

        // For Driver Role: simulate cab moving along route & push GPS coordinates
        if (this.role === 'driver') {
            this.simulationTicker = setInterval(() => {
                if (this.simPaused) return;
                if ((this.status === 'accepted' || this.status === 'ongoing') && this.routeGpsPoints.length > 0) {
                    if (this.currentStep < this.routeGpsPoints.length) {
                        const pt = this.routeGpsPoints[this.currentStep];
                        this.driver = { lat: pt.lat, lng: pt.lng };
                        this.trailPoints.push({ lat: pt.lat, lng: pt.lng });
                        if (this.trailPoints.length > 250) this.trailPoints.shift();

                        $.ajax({
                            url: 'index.php?controller=driver&action=postLocation',
                            method: 'POST',
                            data: {
                                latitude: pt.lat,
                                longitude: pt.lng,
                                csrf_token: window.csrfToken
                            },
                            dataType: 'json'
                        });

                        this.currentStep = Math.min(this.currentStep + this.simSpeed, this.routeGpsPoints.length);
                        this.emitTelemetry();
                    } else {
                        // Arrived — notify ONCE only!
                        if (this.status === 'accepted' && !this.arrivedPickupNotified) {
                            this.arrivedPickupNotified = true;
                            $('#arriveBtn').prop('disabled', false).removeClass('btn-secondary').addClass('btn-success');
                            if (window.showToast) {
                                window.showToast('Arrived at Pickup', 'You reached the pickup point. Ask passenger for OTP and start ride.', 'success');
                            }
                            this.emitTelemetry();
                        } else if (this.status === 'ongoing' && !this.arrivedDropNotified) {
                            this.arrivedDropNotified = true;
                            $('#completeBtn').prop('disabled', false).removeClass('btn-secondary').addClass('btn-success').text('Reached Destination — Complete Ride');
                            if (window.showToast) {
                                window.showToast('Destination Reached', 'You have arrived at drop-off. Tap Complete Ride.', 'success');
                            }
                            this.emitTelemetry();
                        }
                    }
                }
            }, 900);
        }
    }

    destroy() {
        if (this.rafId) cancelAnimationFrame(this.rafId);
        if (this.statusPoller) clearInterval(this.statusPoller);
        if (this.telemetryTicker) clearInterval(this.telemetryTicker);
        if (this.simulationTicker) clearInterval(this.simulationTicker);
    }
}
