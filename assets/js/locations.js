// Smart Cab Booking System - Shared Locations Registry & Coverage Map Engine
// Location: assets/js/locations.js

window.SMARTCAB_LOCATIONS = [
    // Original 5 landmarks (keys kept unchanged for DB compatibility)
    { value: 'Airport', name: 'Indira Gandhi Intl Airport (T3)', shortLabel: 'IGI Airport (T3)', area: 'South West Delhi', category: 'airport', lat: 28.5562, lng: 77.1000, color: '#9333ea', code: 'AP' },
    { value: 'Metro Station', name: 'Connaught Place Metro', shortLabel: 'Connaught Place', area: 'Central Delhi', category: 'transit', lat: 28.6139, lng: 77.2090, color: '#f59e0b', code: 'CP' },
    { value: 'Downtown Mall', name: 'Select Citywalk Mall', shortLabel: 'Citywalk Mall', area: 'Central / Saket', category: 'mall', lat: 28.6304, lng: 77.2177, color: '#ef4444', code: 'CM' },
    { value: 'University Campus', name: 'Delhi University (North Campus)', shortLabel: 'Delhi University', area: 'North Delhi', category: 'education', lat: 28.6863, lng: 77.2218, color: '#2563eb', code: 'DU' },
    { value: 'IT Park', name: 'Noida IT Park Sector 62', shortLabel: 'Noida IT Park', area: 'Noida East', category: 'business', lat: 28.5355, lng: 77.3910, color: '#10b981', code: 'IT' },

    // Additional Delhi NCR hubs
    { value: 'New Delhi Railway Station', name: 'New Delhi Railway Station', shortLabel: 'NDLS Railway Stn', area: 'Central Delhi', category: 'transit', lat: 28.6429, lng: 77.2191, color: '#d97706', code: 'RL' },
    { value: 'India Gate', name: 'India Gate (Kartavya Path)', shortLabel: 'India Gate', area: 'Central Delhi', category: 'landmark', lat: 28.6129, lng: 77.2295, color: '#0ea5e9', code: 'IG' },
    { value: 'AIIMS Hospital', name: 'AIIMS Hospital', shortLabel: 'AIIMS Hospital', area: 'South Delhi', category: 'hospital', lat: 28.5672, lng: 77.2100, color: '#dc2626', code: 'AI' },
    { value: 'Cyber City Gurgaon', name: 'DLF Cyber City Gurugram', shortLabel: 'Cyber City', area: 'Gurugram', category: 'business', lat: 28.4950, lng: 77.0895, color: '#059669', code: 'CC' },
    { value: 'Lajpat Nagar Market', name: 'Lajpat Nagar Central Market', shortLabel: 'Lajpat Nagar', area: 'South Delhi', category: 'mall', lat: 28.5677, lng: 77.2433, color: '#e11d48', code: 'LN' },
    { value: 'Akshardham Temple', name: 'Akshardham Temple', shortLabel: 'Akshardham', area: 'East Delhi', category: 'landmark', lat: 28.6127, lng: 77.2773, color: '#0284c7', code: 'AK' },
    { value: 'Karol Bagh Market', name: 'Karol Bagh Market', shortLabel: 'Karol Bagh', area: 'West Delhi', category: 'mall', lat: 28.6519, lng: 77.1909, color: '#be123c', code: 'KB' },
    { value: 'Hauz Khas Village', name: 'Hauz Khas Village', shortLabel: 'Hauz Khas', area: 'South Delhi', category: 'landmark', lat: 28.5494, lng: 77.2001, color: '#6366f1', code: 'HK' },
    { value: 'Noida Sector 18', name: 'Noida Sector 18 (DLF Mall)', shortLabel: 'Noida Sec 18', area: 'Noida', category: 'mall', lat: 28.5708, lng: 77.3261, color: '#f97316', code: 'N18' },
    { value: 'Rohini Sector 10', name: 'Rohini Sec 10 (Metro Walk)', shortLabel: 'Rohini Sec 10', area: 'North West Delhi', category: 'education', lat: 28.7240, lng: 77.1135, color: '#3b82f6', code: 'RH' },
    { value: 'Dwarka Sector 21', name: 'Dwarka Sector 21 Metro Hub', shortLabel: 'Dwarka Sec 21', area: 'South West Delhi', category: 'transit', lat: 28.5523, lng: 77.0583, color: '#f59e0b', code: 'DW' }
];

window.SMARTCAB_CATEGORIES = {
    all: { label: 'All', color: '#334155' },
    airport: { label: 'Airport', color: '#9333ea' },
    transit: { label: 'Transit', color: '#f59e0b' },
    mall: { label: 'Malls & Markets', color: '#ef4444' },
    business: { label: 'IT & Business', color: '#10b981' },
    education: { label: 'Education', color: '#2563eb' },
    hospital: { label: 'Hospital', color: '#dc2626' },
    landmark: { label: 'Landmarks', color: '#0ea5e9' }
};

window.findSmartCabLocation = function(value) {
    if (!value) return null;
    return window.SMARTCAB_LOCATIONS.find(l => l.value === value) || null;
};

window.haversineKm = function(lat1, lng1, lat2, lng2) {
    const dLat = lat2 - lat1;
    const dLng = lng2 - lng1;
    return Math.sqrt(dLat * dLat + dLng * dLng) * 111.32;
};

window.buildLocationOptionsHtml = function(placeholderText, excludeValues = []) {
    const groups = {
        airport: { label: 'Airport', items: [] },
        transit: { label: 'Metro & Railway Hubs', items: [] },
        business: { label: 'IT & Business Parks', items: [] },
        mall: { label: 'Malls & Markets', items: [] },
        landmark: { label: 'Landmarks & Culture', items: [] },
        education: { label: 'Universities & Campus', items: [] },
        hospital: { label: 'Hospitals', items: [] }
    };

    window.SMARTCAB_LOCATIONS.forEach(loc => {
        if (excludeValues.includes(loc.value)) return;
        const g = groups[loc.category] || groups.landmark;
        g.items.push(loc);
    });

    let html = `<option value="" disabled selected>${placeholderText}</option>`;
    Object.keys(groups).forEach(key => {
        const g = groups[key];
        if (g.items.length === 0) return;
        html += `<optgroup label="${g.label}">`;
        g.items.forEach(loc => {
            html += `<option value="${loc.value}" data-lat="${loc.lat}" data-lng="${loc.lng}" data-area="${loc.area}" data-category="${loc.category}">${loc.name} — ${loc.area}</option>`;
        });
        html += `</optgroup>`;
    });
    return html;
};

// Interactive High-DPI Coverage Map Canvas
class SmartCabCoverageMap {
    constructor(canvasId, options = {}) {
        this.canvas = document.getElementById(canvasId);
        if (!this.canvas) return;
        this.ctx = this.canvas.getContext('2d');
        this.options = options;
        this.locations = window.SMARTCAB_LOCATIONS;
        this.activeCategory = 'all';
        this.selectedPickup = null;
        this.selectedDrop = null;
        this.selectedStops = [];
        this.hoveredLocation = null;
        this.darkMode = false;
        this.projected = [];

        // Real Delhi NCR bounding box (padded)
        this.bounds = {
            minLat: 28.470,
            maxLat: 28.750,
            minLng: 77.025,
            maxLng: 77.425
        };

        // Road corridors connecting real NCR hubs
        this.corridors = [
            ['Rohini Sector 10', 'University Campus'],
            ['University Campus', 'Karol Bagh Market'],
            ['University Campus', 'New Delhi Railway Station'],
            ['New Delhi Railway Station', 'Metro Station'],
            ['Karol Bagh Market', 'Metro Station'],
            ['Metro Station', 'Downtown Mall'],
            ['Metro Station', 'India Gate'],
            ['India Gate', 'Akshardham Temple'],
            ['Akshardham Temple', 'Noida Sector 18'],
            ['Noida Sector 18', 'IT Park'],
            ['India Gate', 'Lajpat Nagar Market'],
            ['Lajpat Nagar Market', 'Noida Sector 18'],
            ['Lajpat Nagar Market', 'AIIMS Hospital'],
            ['AIIMS Hospital', 'Hauz Khas Village'],
            ['Hauz Khas Village', 'Airport'],
            ['Airport', 'Dwarka Sector 21'],
            ['Airport', 'Cyber City Gurgaon'],
            ['Hauz Khas Village', 'Cyber City Gurgaon'],
            ['Karol Bagh Market', 'Dwarka Sector 21'],
            ['Rohini Sector 10', 'Karol Bagh Market']
        ];

        this.bindEvents();
        this.resize();
        window.addEventListener('resize', () => this.resize());
    }

    resize() {
        const container = this.canvas.parentElement;
        const w = Math.max(container.clientWidth || 600, 300);
        const h = this.options.height || 390;
        const dpr = window.devicePixelRatio || 1;
        this.width = w;
        this.height = h;
        this.canvas.width = Math.round(w * dpr);
        this.canvas.height = Math.round(h * dpr);
        this.canvas.style.width = w + 'px';
        this.canvas.style.height = h + 'px';
        this.ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        this.draw();
    }

    project(lat, lng) {
        const padX = 48;
        const padY = 42;
        const x = padX + ((lng - this.bounds.minLng) / (this.bounds.maxLng - this.bounds.minLng)) * (this.width - padX * 2);
        const y = this.height - (padY + ((lat - this.bounds.minLat) / (this.bounds.maxLat - this.bounds.minLat)) * (this.height - padY * 2));
        return { x, y };
    }

    setCategory(category) {
        this.activeCategory = category || 'all';
        this.draw();
    }

    setDarkMode(enabled) {
        this.darkMode = !!enabled;
        this.draw();
    }

    setSelection(pickup, drop, stops = []) {
        this.selectedPickup = pickup || null;
        this.selectedDrop = drop || null;
        this.selectedStops = Array.isArray(stops) ? stops : [];
        this.draw();
    }

    bindEvents() {
        const getPointer = (e) => {
            const rect = this.canvas.getBoundingClientRect();
            return { x: e.clientX - rect.left, y: e.clientY - rect.top };
        };

        this.canvas.addEventListener('mousemove', (e) => {
            const pt = getPointer(e);
            let found = null;
            let bestDist = 18;
            for (const item of this.projected) {
                const d = Math.hypot(pt.x - item.x, pt.y - item.y);
                if (d < bestDist) {
                    bestDist = d;
                    found = item.loc;
                }
            }
            if (found !== this.hoveredLocation) {
                this.hoveredLocation = found;
                this.canvas.style.cursor = found ? 'pointer' : 'default';
                this.draw();
            }
        });

        this.canvas.addEventListener('mouseleave', () => {
            if (this.hoveredLocation) {
                this.hoveredLocation = null;
                this.draw();
            }
        });

        this.canvas.addEventListener('click', () => {
            if (this.hoveredLocation && typeof this.options.onPinClick === 'function') {
                this.options.onPinClick(this.hoveredLocation);
            }
        });
    }

    drawBackground(ctx, w, h) {
        const dark = this.darkMode;
        ctx.fillStyle = dark ? '#0f172a' : '#eef2f6';
        ctx.fillRect(0, 0, w, h);

        // Subtle coordinate grid
        ctx.strokeStyle = dark ? 'rgba(148,163,184,0.08)' : 'rgba(148,163,184,0.22)';
        ctx.lineWidth = 1;
        for (let x = 0; x < w; x += 44) {
            ctx.beginPath();
            ctx.moveTo(x, 0);
            ctx.lineTo(x, h);
            ctx.stroke();
        }
        for (let y = 0; y < h; y += 44) {
            ctx.beginPath();
            ctx.moveTo(0, y);
            ctx.lineTo(w, y);
            ctx.stroke();
        }

        // Green belt / parks
        ctx.fillStyle = dark ? 'rgba(16, 185, 129, 0.12)' : '#d9f0dc';
        const parks = [
            { lat: 28.595, lng: 77.220, r: 26 },
            { lat: 28.665, lng: 77.185, r: 30 },
            { lat: 28.545, lng: 77.192, r: 24 },
            { lat: 28.525, lng: 77.310, r: 22 }
        ];
        parks.forEach(pk => {
            const p = this.project(pk.lat, pk.lng);
            ctx.beginPath();
            ctx.arc(p.x, p.y, pk.r, 0, Math.PI * 2);
            ctx.fill();
        });

        // Stylized Yamuna River
        const riverCoords = [
            [28.745, 77.255],
            [28.690, 77.250],
            [28.640, 77.256],
            [28.600, 77.268],
            [28.555, 77.305],
            [28.485, 77.345]
        ];
        ctx.save();
        ctx.strokeStyle = dark ? 'rgba(56, 189, 248, 0.25)' : '#bae6fd';
        ctx.lineWidth = 14;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.beginPath();
        riverCoords.forEach((c, idx) => {
            const p = this.project(c[0], c[1]);
            if (idx === 0) ctx.moveTo(p.x, p.y);
            else ctx.lineTo(p.x, p.y);
        });
        ctx.stroke();
        ctx.restore();

        // Zone watermark labels
        ctx.save();
        ctx.fillStyle = dark ? 'rgba(226,232,240,0.22)' : 'rgba(71,85,105,0.25)';
        ctx.font = '700 10px Outfit, Inter, sans-serif';
        ctx.textAlign = 'center';
        const zones = [
            { text: 'NORTH DELHI', lat: 28.715, lng: 77.225 },
            { text: 'WEST DELHI', lat: 28.610, lng: 77.080 },
            { text: 'SOUTH DELHI', lat: 28.525, lng: 77.215 },
            { text: 'GURUGRAM', lat: 28.482, lng: 77.095 },
            { text: 'NOIDA', lat: 28.590, lng: 77.375 }
        ];
        zones.forEach(z => {
            const p = this.project(z.lat, z.lng);
            ctx.fillText(z.text, p.x, p.y);
        });
        ctx.restore();
    }

    drawCorridors(ctx) {
        const dark = this.darkMode;
        const mapByVal = {};
        this.locations.forEach(l => mapByVal[l.value] = l);

        // Outer road casing
        ctx.save();
        ctx.strokeStyle = dark ? '#1e293b' : '#d5dde7';
        ctx.lineWidth = 6;
        ctx.lineCap = 'round';
        this.corridors.forEach(([a, b]) => {
            const la = mapByVal[a];
            const lb = mapByVal[b];
            if (!la || !lb) return;
            const pa = this.project(la.lat, la.lng);
            const pb = this.project(lb.lat, lb.lng);
            ctx.beginPath();
            ctx.moveTo(pa.x, pa.y);
            ctx.lineTo(pb.x, pb.y);
            ctx.stroke();
        });

        // Inner road fill
        ctx.strokeStyle = dark ? '#334155' : '#ffffff';
        ctx.lineWidth = 3;
        this.corridors.forEach(([a, b]) => {
            const la = mapByVal[a];
            const lb = mapByVal[b];
            if (!la || !lb) return;
            const pa = this.project(la.lat, la.lng);
            const pb = this.project(lb.lat, lb.lng);
            ctx.beginPath();
            ctx.moveTo(pa.x, pa.y);
            ctx.lineTo(pb.x, pb.y);
            ctx.stroke();
        });
        ctx.restore();
    }

    drawSelectedRoute(ctx) {
        if (!this.selectedPickup || !this.selectedDrop || this.selectedPickup === this.selectedDrop) {
            return;
        }
        const pickupLoc = window.findSmartCabLocation(this.selectedPickup);
        const dropLoc = window.findSmartCabLocation(this.selectedDrop);
        if (!pickupLoc || !dropLoc) return;

        const routeLocs = [pickupLoc];
        this.selectedStops.forEach(s => {
            const sl = window.findSmartCabLocation(s.location);
            if (sl) routeLocs.push(sl);
        });
        routeLocs.push(dropLoc);

        ctx.save();
        // Glow underline
        ctx.strokeStyle = 'rgba(37, 99, 235, 0.25)';
        ctx.lineWidth = 10;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.beginPath();
        routeLocs.forEach((loc, idx) => {
            const p = this.project(loc.lat, loc.lng);
            if (idx === 0) ctx.moveTo(p.x, p.y);
            else ctx.lineTo(p.x, p.y);
        });
        ctx.stroke();

        // Main dashed route line
        ctx.strokeStyle = '#2563eb';
        ctx.lineWidth = 4;
        ctx.setLineDash([8, 6]);
        ctx.beginPath();
        routeLocs.forEach((loc, idx) => {
            const p = this.project(loc.lat, loc.lng);
            if (idx === 0) ctx.moveTo(p.x, p.y);
            else ctx.lineTo(p.x, p.y);
        });
        ctx.stroke();
        ctx.setLineDash([]);

        // Midpoint directional arrow / km chip
        for (let i = 0; i < routeLocs.length - 1; i++) {
            const p1 = this.project(routeLocs[i].lat, routeLocs[i].lng);
            const p2 = this.project(routeLocs[i + 1].lat, routeLocs[i + 1].lng);
            const mx = (p1.x + p2.x) / 2;
            const my = (p1.y + p2.y) / 2;
            const distKm = window.haversineKm(routeLocs[i].lat, routeLocs[i].lng, routeLocs[i + 1].lat, routeLocs[i + 1].lng);

            ctx.fillStyle = '#1d4ed8';
            const label = distKm.toFixed(1) + ' km';
            ctx.font = 'bold 9px Inter, sans-serif';
            const tw = ctx.measureText(label).width + 10;
            ctx.beginPath();
            ctx.roundRect(mx - tw / 2, my - 9, tw, 18, 9);
            ctx.fill();
            ctx.strokeStyle = '#ffffff';
            ctx.lineWidth = 1.5;
            ctx.stroke();
            ctx.fillStyle = '#ffffff';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(label, mx, my);
        }
        ctx.restore();
    }

    drawTooltip(ctx, loc, x, y) {
        ctx.save();
        const title = loc.name;
        const sub = `${loc.area} • ${loc.lat.toFixed(4)}, ${loc.lng.toFixed(4)}`;
        ctx.font = 'bold 11px Inter, sans-serif';
        const w1 = ctx.measureText(title).width;
        ctx.font = '10px Inter, sans-serif';
        const w2 = ctx.measureText(sub).width;
        const bw = Math.max(w1, w2) + 18;
        const bh = 38;

        let bx = x - bw / 2;
        let by = y - bh - 18;
        if (bx < 8) bx = 8;
        if (bx + bw > this.width - 8) bx = this.width - bw - 8;
        if (by < 8) by = y + 18;

        ctx.fillStyle = 'rgba(15, 23, 42, 0.94)';
        ctx.beginPath();
        ctx.roundRect(bx, by, bw, bh, 8);
        ctx.fill();
        ctx.strokeStyle = 'rgba(255,255,255,0.2)';
        ctx.lineWidth = 1;
        ctx.stroke();

        ctx.fillStyle = '#ffffff';
        ctx.font = 'bold 11px Inter, sans-serif';
        ctx.textAlign = 'left';
        ctx.textBaseline = 'top';
        ctx.fillText(title, bx + 9, by + 7);
        ctx.fillStyle = '#cbd5e1';
        ctx.font = '10px Inter, sans-serif';
        ctx.fillText(sub, bx + 9, by + 21);
        ctx.restore();
    }

    draw() {
        const ctx = this.ctx;
        if (!ctx) return;

        this.drawBackground(ctx, this.width, this.height);
        this.drawCorridors(ctx);
        this.drawSelectedRoute(ctx);

        this.projected = [];
        const stopIndexMap = {};
        this.selectedStops.forEach((s, idx) => {
            stopIndexMap[s.location] = idx + 1;
        });

        // Draw locations
        this.locations.forEach(loc => {
            const p = this.project(loc.lat, loc.lng);
            this.projected.push({ loc, x: p.x, y: p.y });

            const isPickup = loc.value === this.selectedPickup;
            const isDrop = loc.value === this.selectedDrop;
            const stopNum = stopIndexMap[loc.value] || 0;
            const isHovered = this.hoveredLocation && this.hoveredLocation.value === loc.value;
            const isFilteredOut = this.activeCategory !== 'all' && loc.category !== this.activeCategory && !isPickup && !isDrop && !stopNum;

            ctx.save();
            ctx.globalAlpha = isFilteredOut ? 0.25 : 1;

            if (isPickup || isDrop || stopNum > 0) {
                const badgeColor = isPickup ? '#10b981' : (isDrop ? '#ef4444' : '#f59e0b');
                const badgeText = isPickup ? 'A' : (isDrop ? (this.selectedStops.length > 0 ? String.fromCharCode(66 + this.selectedStops.length) : 'B') : 'S' + stopNum);

                // Soft ring
                ctx.beginPath();
                ctx.arc(p.x, p.y, 16, 0, Math.PI * 2);
                ctx.fillStyle = isPickup ? 'rgba(16,185,129,0.22)' : (isDrop ? 'rgba(239,68,68,0.22)' : 'rgba(245,158,11,0.25)');
                ctx.fill();

                ctx.beginPath();
                ctx.arc(p.x, p.y, 11, 0, Math.PI * 2);
                ctx.fillStyle = badgeColor;
                ctx.fill();
                ctx.strokeStyle = '#ffffff';
                ctx.lineWidth = 2.5;
                ctx.stroke();

                ctx.fillStyle = '#ffffff';
                ctx.font = 'bold 10px Inter, sans-serif';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText(badgeText, p.x, p.y + 0.5);
            } else {
                const r = isHovered ? 9.5 : 7;
                ctx.beginPath();
                ctx.arc(p.x, p.y, r, 0, Math.PI * 2);
                ctx.fillStyle = loc.color;
                ctx.fill();
                ctx.strokeStyle = '#ffffff';
                ctx.lineWidth = 2;
                ctx.stroke();
            }

            // Short label
            ctx.font = (isPickup || isDrop || stopNum || isHovered) ? 'bold 10px Inter, sans-serif' : '600 9px Inter, sans-serif';
            const label = loc.shortLabel;
            const lw = ctx.measureText(label).width;
            const labelY = p.y - (isPickup || isDrop || stopNum ? 20 : 14);

            ctx.fillStyle = this.darkMode ? 'rgba(15,23,42,0.8)' : 'rgba(255,255,255,0.88)';
            ctx.beginPath();
            ctx.roundRect(p.x - lw / 2 - 4, labelY - 7, lw + 8, 13, 4);
            ctx.fill();

            ctx.fillStyle = this.darkMode ? '#f1f5f9' : '#1e293b';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(label, p.x, labelY);
            ctx.restore();
        });

        // Subtle compass N indicator
        ctx.save();
        ctx.fillStyle = this.darkMode ? 'rgba(15,23,42,0.75)' : 'rgba(255,255,255,0.85)';
        ctx.beginPath();
        ctx.arc(this.width - 26, 26, 15, 0, Math.PI * 2);
        ctx.fill();
        ctx.strokeStyle = this.darkMode ? '#475569' : '#cbd5e1';
        ctx.lineWidth = 1;
        ctx.stroke();
        ctx.fillStyle = '#ef4444';
        ctx.font = 'bold 10px Outfit, sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText('N', this.width - 26, 26);
        ctx.restore();

        // Draw hover tooltip on top
        if (this.hoveredLocation) {
            const p = this.project(this.hoveredLocation.lat, this.hoveredLocation.lng);
            this.drawTooltip(ctx, this.hoveredLocation, p.x, p.y);
        }
    }
}

window.SmartCabCoverageMap = SmartCabCoverageMap;
