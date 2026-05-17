import { getCurrentPosition, calculateDistance } from '../../utils/geolocation';
import { showToast } from '../../utils/toast';

document.addEventListener('DOMContentLoaded', () => {

    // ─── Geolocation State ───────────────────────────────────────
    const mapEl          = document.getElementById('miniMap');
    const coordStatus    = document.getElementById('userCoordStatus');
    const distanceBadge  = document.getElementById('distanceBadge');
    const btnCheckin     = document.getElementById('btnCheckin');
    const btnCheckout    = document.getElementById('btnCheckout');
    const shiftSelect    = document.getElementById('shiftSelect');

    let officeLat, officeLng, officeRadius;

    if (mapEl) {
        officeLat    = parseFloat(mapEl.getAttribute('data-lat'));
        officeLng    = parseFloat(mapEl.getAttribute('data-lng'));
        officeRadius = parseInt(mapEl.getAttribute('data-radius'), 10);
        startTracking();
        setInterval(startTracking, 10000);
    }

    async function startTracking() {
        try {
            const pos  = await getCurrentPosition();
            const dist = calculateDistance(pos.lat, pos.lng, officeLat, officeLng);
            const inRange = dist <= officeRadius;

            if (coordStatus) {
                coordStatus.innerText = `${pos.lat.toFixed(6)}, ${pos.lng.toFixed(6)}`;
            }

            if (distanceBadge) {
                distanceBadge.innerText = `${dist}m dari lokasi`;
                distanceBadge.className = `text-[10px] font-black px-2.5 py-1 rounded-lg shrink-0 transition-colors ${
                    inRange
                        ? 'bg-green-100 dark:bg-green-500/20 text-green-700 dark:text-green-400'
                        : 'bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400'
                }`;
            }
        } catch (e) {
            if (coordStatus) coordStatus.innerText = 'Gagal mendapatkan lokasi';
        }
    }

    // ─── Check-In ────────────────────────────────────────────────
    if (btnCheckin) {
        btnCheckin.addEventListener('click', async () => {
            // Validate shift selection
            if (!shiftSelect || !shiftSelect.value) {
                showToast('Pilih jam perkuliahan terlebih dahulu!', 'error');
                shiftSelect?.focus();
                return;
            }

            const selectedOption = shiftSelect.options[shiftSelect.selectedIndex];
            const shiftId        = shiftSelect.value;
            const locationId     = btnCheckin.getAttribute('data-location-id');
            const origContent    = btnCheckin.innerHTML;

            try {
                btnCheckin.disabled = true;
                btnCheckin.innerHTML = '<span class="animate-spin text-2xl">◌</span>';

                showToast('Memverifikasi lokasi...', 'info');
                const pos  = await getCurrentPosition();
                const dist = calculateDistance(pos.lat, pos.lng, officeLat, officeLng);

                if (dist > officeRadius) {
                    throw new Error(`Di luar jangkauan (${dist}m dari lokasi). Batas: ${officeRadius}m`);
                }

                const url = btnCheckin.getAttribute('data-url');
                const response = await axios.post(url, {
                    lat:         pos.lat,
                    lng:         pos.lng,
                    accuracy:    pos.accuracy,
                    location_id: locationId,
                    shift_id:    shiftId,
                });

                showToast(response.data.message, 'success');
                setTimeout(() => window.location.reload(), 1500);
            } catch (error) {
                btnCheckin.disabled  = false;
                btnCheckin.innerHTML = origContent;
                const msg = error.response?.data?.message || error.message || 'Terjadi kesalahan';
                showToast(msg, 'error');
            }
        });
    }

    // ─── Check-Out ───────────────────────────────────────────────
    if (btnCheckout) {
        btnCheckout.addEventListener('click', async () => {
            const origContent = btnCheckout.innerHTML;
            try {
                btnCheckout.disabled = true;
                btnCheckout.innerHTML = '<span class="animate-spin text-2xl">◌</span>';

                showToast('Memverifikasi lokasi...', 'info');
                const pos  = await getCurrentPosition();
                const dist = calculateDistance(pos.lat, pos.lng, officeLat, officeLng);

                if (dist > officeRadius) {
                    throw new Error(`Di luar jangkauan (${dist}m dari lokasi). Batas: ${officeRadius}m`);
                }

                const url = btnCheckout.getAttribute('data-url');
                const response = await axios.post(url, {
                    lat:      pos.lat,
                    lng:      pos.lng,
                    accuracy: pos.accuracy,
                });

                showToast(response.data.message, 'success');
                setTimeout(() => window.location.reload(), 1500);
            } catch (error) {
                btnCheckout.disabled  = false;
                btnCheckout.innerHTML = origContent;
                const msg = error.response?.data?.message || error.message || 'Gagal absen keluar';
                showToast(msg, 'error');
            }
        });
    }
});
