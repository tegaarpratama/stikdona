import { initClock } from '../../utils/clock';
import { getCurrentPosition, calculateDistance } from '../../utils/geolocation';
import { showToast } from '../../utils/toast';

document.addEventListener('DOMContentLoaded', () => {
    // 1. Initialize Clocks
    initClock('liveClockHeader');
    initClock('liveClockMain');

    // 2. Map & Location State
    const mapEl = document.getElementById('miniMap');
    const distanceStatus = document.getElementById('distanceStatus');
    const distanceBadge = document.getElementById('distanceBadge');
    const userCoordStatus = document.getElementById('userCoordStatus');
    const userAddressStatus = document.getElementById('userAddressStatus');
    
    const btnCheckin = document.getElementById('btnCheckin');
    const btnCheckout = document.getElementById('btnCheckout');
    
    let map;
    let officeMarker;
    let userMarker;
    let userCircle;
    let officeLat, officeLng, officeRadius;
    let lastReverseGeocodePos = null;

    if (mapEl) {
        officeLat = parseFloat(mapEl.getAttribute('data-lat'));
        officeLng = parseFloat(mapEl.getAttribute('data-lng'));
        officeRadius = parseInt(mapEl.getAttribute('data-radius'), 10);
        
        map = L.map('miniMap', {
            zoomControl: true,
            scrollWheelZoom: true,
            touchZoom: true,
            dragging: true,
            attributionControl: false
        }).setView([officeLat, officeLng], 16);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        // Custom Office Icon
        const officeIcon = L.divIcon({
            className: 'custom-office-icon',
            html: `<div class="relative flex items-center justify-center">
                    <div class="absolute w-12 h-12 bg-red-500/20 rounded-full animate-ping"></div>
                    <div class="relative w-8 h-8 bg-[#CC0000] rounded-lg shadow-lg flex items-center justify-center border-2 border-white">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                   </div>`,
            iconSize: [40, 40],
            iconAnchor: [20, 20]
        });

        officeMarker = L.marker([officeLat, officeLng], {icon: officeIcon}).addTo(map);
            
        L.circle([officeLat, officeLng], {
            color: '#CC0000',
            fillColor: '#f03',
            fillOpacity: 0.1,
            weight: 2,
            dashArray: '5, 10',
            radius: officeRadius
        }).addTo(map);

        trackUserLocation();
        // Constant tracking every 10 seconds
        setInterval(trackUserLocation, 10000);
    }

    async function trackUserLocation() {
        try {
            const pos = await getCurrentPosition();
            const lat = pos.lat;
            const lng = pos.lng;

            updateUserOnMap(lat, lng, pos.accuracy);
            
            const dist = calculateDistance(lat, lng, officeLat, officeLng);
            const inRange = dist <= officeRadius;
            
            // Update UI Elements
            if (userCoordStatus) {
                userCoordStatus.innerText = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            }

            if (userAddressStatus) {
                // Reverse geocode only if strictly necessary to respect OSM Rate Limits (Moved > 100m)
                if (!lastReverseGeocodePos || calculateDistance(lat, lng, lastReverseGeocodePos.lat, lastReverseGeocodePos.lng) > 100) {
                    lastReverseGeocodePos = { lat, lng };
                    userAddressStatus.innerText = "Mendeteksi alamat...";
                    userAddressStatus.classList.add('animate-pulse');
                    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                        .then(res => res.json())
                        .then(data => {
                            userAddressStatus.classList.remove('animate-pulse');
                            if (data && data.display_name) {
                                // Shorten the string: pick only the first 3 segments
                                let parts = data.display_name.split(',');
                                userAddressStatus.innerText = parts.slice(0, 3).join(',').trim();
                                userAddressStatus.title = data.display_name; // Full address on hover
                            }
                        })
                        .catch(() => {
                            userAddressStatus.classList.remove('animate-pulse');
                            userAddressStatus.innerText = "Koordinat tidak valid";
                        });
                }
            }

            if (distanceBadge) {
                distanceBadge.innerText = `${dist}m dari kantor`;
                distanceBadge.className = `px-3 py-1 text-[10px] font-black rounded-lg border transition-colors ${
                    inRange ? 'bg-green-100 text-green-700 border-green-200' : 'bg-red-50 text-red-700 border-red-200'
                }`;
            }

            if (distanceStatus) {
                distanceStatus.innerHTML = inRange 
                    ? '<span class="text-green-600 dark:text-green-400">✓ ANDA BERADA DALAM RADIUS KANTOR</span>' 
                    : `<span class="text-red-600 dark:text-red-400">✕ DI LUAR RADIUS (${dist}m)</span>`;
            }
                
        } catch (e) {
            if (distanceStatus) distanceStatus.innerHTML = `<span class="text-red-500">Error Geolocation: ${e.message}</span>`;
            console.error('GPS Error:', e);
        }
    }

    function updateUserOnMap(lat, lng, accuracy) {
        if (userMarker) {
            userMarker.setLatLng([lat, lng]);
            userCircle.setLatLng([lat, lng]).setRadius(accuracy);
        } else {
            const userIcon = L.divIcon({
                className: 'user-location-marker',
                html: `<div class="w-4 h-4 bg-blue-600 rounded-full border-2 border-white shadow-md"></div>`,
                iconSize: [16, 16],
                iconAnchor: [8, 8]
            });

            userMarker = L.marker([lat, lng], {icon: userIcon}).addTo(map);
            userCircle = L.circle([lat, lng], {
                radius: accuracy,
                weight: 1,
                color: '#3b82f6',
                fillColor: '#3b82f6',
                fillOpacity: 0.15
            }).addTo(map);

            // First time tracking: Always show exactly how far away the user is from the office radius
            const bounds = L.featureGroup([officeMarker, userMarker]).getBounds();
            map.fitBounds(bounds, { padding: [50, 50] });
        }
    }

    // 3. Check-in Action
    if (btnCheckin) {
        btnCheckin.addEventListener('click', async () => {
            const locationId = btnCheckin.getAttribute('data-location-id');
            const shiftId = btnCheckin.getAttribute('data-shift-id');
            
            try {
                btnCheckin.disabled = true;
                const origContent = btnCheckin.innerHTML;
                btnCheckin.innerHTML = '<span class="animate-spin text-2xl font-black">◌</span>';
                
                showToast('Verifikasi lokasi...', 'info');
                const pos = await getCurrentPosition();
                const dist = calculateDistance(pos.lat, pos.lng, officeLat, officeLng);

                if (dist > officeRadius) {
                    throw new Error(`Anda berada di luar radius kantor (${dist}m)`);
                }
                
                const url = btnCheckin.getAttribute('data-url');
                const response = await axios.post(url, {
                    lat: pos.lat,
                    lng: pos.lng,
                    accuracy: pos.accuracy,
                    location_id: locationId,
                    shift_id: shiftId
                });
                
                showToast(response.data.message, 'success');
                setTimeout(() => window.location.reload(), 1500);
            } catch (error) {
                btnCheckin.disabled = false;
                btnCheckin.innerHTML = `<span class="text-xl font-black tracking-tight uppercase">M A S U K</span>`;
                const msg = error.response?.data?.message || error.message || 'Terjadi kesalahan';
                showToast(msg, 'error');
            }
        });
    }

    // 4. Check-out Action
    if (btnCheckout) {
        btnCheckout.addEventListener('click', async () => {
            try {
                btnCheckout.disabled = true;
                btnCheckout.innerHTML = '<span class="animate-spin text-2xl font-black">◌</span>';
                
                showToast('Verifikasi lokasi...', 'info');
                const pos = await getCurrentPosition();
                
                const url = btnCheckout.getAttribute('data-url');
                const response = await axios.post(url, {
                    lat: pos.lat,
                    lng: pos.lng,
                    accuracy: pos.accuracy
                });
                
                showToast(response.data.message, 'success');
                setTimeout(() => window.location.reload(), 1500);
            } catch (error) {
                btnCheckout.disabled = false;
                btnCheckout.innerHTML = `<span class="text-lg font-black tracking-tight uppercase">P U L A N G</span>`;
                const msg = error.response?.data?.message || error.message || 'Gagal absen keluar';
                showToast(msg, 'error');
            }
        });
    }
});
