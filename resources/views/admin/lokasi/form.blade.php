@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-6xl mx-auto" x-data="locationForm()">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.lokasi.index') }}" class="p-2 text-gray-500 hover:text-gray-900 bg-white dark:bg-slate-800 rounded-lg border border-gray-200 dark:border-slate-700 hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">
            {{ isset($location) ? 'Edit Lokasi' : 'Tambah Lokasi Baru' }}
        </h2>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            
            <!-- Map Container -->
            <div class="lg:col-span-7 relative border-b lg:border-b-0 lg:border-r border-gray-100 dark:border-slate-700 min-h-[400px]">
                <div id="map" class="absolute inset-0 z-10"></div>
                <!-- Map Overlay Info -->
                <div class="absolute top-4 left-4 z-20 bg-white/90 dark:bg-slate-800/90 backdrop-blur-sm p-3 rounded-xl shadow-lg border border-gray-100 dark:border-slate-700 pointer-events-none">
                    <p class="text-xs font-bold text-gray-800 dark:text-gray-200" x-text="tempName || 'Pusat Area'"></p>
                    <p class="text-[10px] text-gray-500 font-mono mt-0.5">Radius: <span x-text="lat && lng ? radius + 'm' : '--'"></span></p>
                </div>
                <div class="absolute bottom-4 left-4 right-4 z-20 bg-white/90 dark:bg-slate-800/90 backdrop-blur-sm p-3 rounded-xl shadow-lg border border-gray-100 dark:border-slate-700 pointer-events-none">
                    <div class="flex gap-2 items-start text-[11px] text-gray-600 dark:text-gray-300">
                        <svg class="w-4 h-4 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p><strong>Tips:</strong> Klik di mana saja pada peta, atau geser pin merah (marker) untuk mengatur koordinat secara otomatis.</p>
                    </div>
                </div>
            </div>

            <!-- Form Container -->
            <div class="lg:col-span-5 p-6 sm:p-8">
                <form action="{{ isset($location) ? route('admin.lokasi.update', $location->id) : route('admin.lokasi.store') }}" method="POST">
                    @csrf
                    @if(isset($location))
                        @method('PUT')
                    @endif

                    <div class="space-y-6">
                        <!-- Location Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Lokasi <span class="text-emerald-600">*</span></label>
                            <input type="text" name="name" id="name" x-model="tempName"
                                class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-emerald-600 focus:ring focus:ring-emerald-600/20 @error('name') border-red-500 @enderror" 
                                required placeholder="Contoh: Kampus Utama STIKES Dona">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <!-- Latitude -->
                            <div>
                                <label for="latitude" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Latitude <span class="text-emerald-600">*</span></label>
                                <input type="text" name="latitude" id="latitude" x-model="lat" @input="updateMapFromInputs"
                                    class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-emerald-600 focus:ring focus:ring-emerald-600/20 font-mono text-sm @error('latitude') border-red-500 @enderror" 
                                    required placeholder="-6.2238459">
                                @error('latitude')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Longitude -->
                            <div>
                                <label for="longitude" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Longitude <span class="text-emerald-600">*</span></label>
                                <input type="text" name="longitude" id="longitude" x-model="lng" @input="updateMapFromInputs"
                                    class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-emerald-600 focus:ring focus:ring-emerald-600/20 font-mono text-sm @error('longitude') border-red-500 @enderror" 
                                    required placeholder="106.8159846">
                                @error('longitude')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Radius -->
                        <div>
                            <label for="radius_meters" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Radius Toleransi (Meter) <span class="text-emerald-600">*</span></label>
                            <div class="relative">
                                <input type="number" name="radius_meters" id="radius_meters" x-model.number="radius" @input="updateCircle" min="10" 
                                    class="w-full rounded-xl border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white shadow-sm focus:border-emerald-600 focus:ring focus:ring-emerald-600/20 pr-16 @error('radius_meters') border-red-500 @enderror" 
                                    required>
                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-gray-500 text-sm font-bold">
                                    M
                                </div>
                            </div>
                            @error('radius_meters')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Is Active -->
                        <div class="pt-2">
                            <label class="flex items-center cursor-pointer p-3 bg-gray-50 dark:bg-slate-900/50 border border-gray-200 dark:border-slate-700 rounded-xl hover:bg-gray-100 dark:hover:bg-slate-900 transition-colors">
                                <div class="relative">
                                    <input type="checkbox" name="is_active" value="1" class="sr-only" {{ old('is_active', $location->is_active ?? true) ? 'checked' : '' }}>
                                    <div class="block bg-gray-300 dark:bg-slate-600 w-12 h-6 rounded-full transition-colors"></div>
                                    <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform"></div>
                                </div>
                                <div class="ml-4 flex-1">
                                    <div class="text-sm font-bold text-gray-900 dark:text-white">Status Lokasi</div>
                                    <div class="text-[10px] text-gray-500 font-medium">Aktifkan untuk digunakan presensi</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-slate-700">
                        <button type="button" @click="resetToCurrentLoc" 
                                class="px-5 py-2.5 text-sm font-bold text-emerald-600 bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-800 rounded-xl hover:bg-red-100 dark:hover:bg-red-900/40 focus:outline-none transition-colors mr-auto disabled:opacity-50"
                                :disabled="isLoadingLoc">
                            <span x-text="isLoadingLoc ? 'Mencari...' : 'Lokasi Saya'"></span>
                        </button>
                        <a href="{{ route('admin.lokasi.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-slate-800 border border-gray-300 dark:border-slate-600 rounded-xl hover:bg-gray-50 dark:hover:bg-slate-700 focus:outline-none transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-emerald-600 border border-transparent rounded-xl hover:bg-emerald-700 focus:outline-none shadow-md hover:shadow-lg transition-all active:scale-95">
                            Simpan Lokasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <style>
    /* Custom Toggle Switch Styles */
    input:checked ~ .block {
        background-color: #10B981; /* Tailwind emerald-500 */
    }
    input:checked ~ .dot {
        transform: translateX(150%);
    }
    
    .leaflet-control-attribution {
        display: none !important;
    }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('locationForm', () => ({
                lat: '{{ old("latitude", $location->latitude ?? "-6.2088") }}',
                lng: '{{ old("longitude", $location->longitude ?? "106.8456") }}',
                radius: {{ old('radius_meters', $location->radius_meters ?? 50) }},
                tempName: '{{ old("name", $location->name ?? "") }}',
                
                map: null,
                marker: null,
                circle: null,
                isLoadingLoc: false,

                init() {
                    const initialLat = parseFloat(this.lat) || -6.2088;
                    const initialLng = parseFloat(this.lng) || 106.8456;

                    // Inisialisasi Peta Leaflet
                    this.map = L.map('map').setView([initialLat, initialLng], 16);

                    L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                        subdomains: 'abcd',
                        maxZoom: 20
                    }).addTo(this.map);

                    // Tambah Marker Merah
                    const myIcon = L.icon({
                        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                        iconSize: [25, 41],
                        iconAnchor: [12, 41],
                        popupAnchor: [1, -34],
                        shadowSize: [41, 41]
                    });

                    this.marker = L.marker([initialLat, initialLng], {
                        icon: myIcon,
                        draggable: true
                    }).addTo(this.map);

                    // Tambah Area Radius
                    this.circle = L.circle([initialLat, initialLng], {
                        color: '#059669',
                        fillColor: '#059669',
                        fillOpacity: 0.15,
                        weight: 2,
                        radius: this.radius || 50
                    }).addTo(this.map);

                    // Event saat Marker digeser
                    this.marker.on('dragend', (e) => {
                        const position = this.marker.getLatLng();
                        this.lat = position.lat.toFixed(7);
                        this.lng = position.lng.toFixed(7);
                        this.updateCirclePosition();
                    });

                    // Event saat Peta diklik
                    this.map.on('click', (e) => {
                        this.lat = e.latlng.lat.toFixed(7);
                        this.lng = e.latlng.lng.toFixed(7);
                        this.marker.setLatLng(e.latlng);
                        this.updateCirclePosition();
                        this.map.panTo(e.latlng);
                    });
                },

                updateMapFromInputs() {
                    const l = parseFloat(this.lat);
                    const g = parseFloat(this.lng);
                    if (!isNaN(l) && !isNaN(g)) {
                        const latLng = new L.LatLng(l, g);
                        this.marker.setLatLng(latLng);
                        this.circle.setLatLng(latLng);
                        this.map.setView(latLng, 16);
                    }
                },

                updateCircle() {
                    if (this.circle && this.radius > 0) {
                        this.circle.setRadius(this.radius);
                    }
                },

                updateCirclePosition() {
                    if (this.circle) {
                        this.circle.setLatLng(this.marker.getLatLng());
                    }
                },

                resetToCurrentLoc() {
                    if (navigator.geolocation) {
                        this.isLoadingLoc = true;
                        
                        // Gunakan memori lokasi terakhir (maximumAge) agar instan
                        navigator.geolocation.getCurrentPosition((position) => {
                            this.lat = position.coords.latitude.toFixed(7);
                            this.lng = position.coords.longitude.toFixed(7);
                            this.updateMapFromInputs();
                            this.isLoadingLoc = false;
                        }, (error) => {
                            this.isLoadingLoc = false;
                            let msg = 'Gagal mendapatkan lokasi.';
                            switch(error.code) {
                                case error.PERMISSION_DENIED:
                                    msg = "Izin lokasi ditolak. Silakan aktifkan izin lokasi di browser Anda.";
                                    break;
                                case error.POSITION_UNAVAILABLE:
                                    msg = "Informasi lokasi tidak tersedia.";
                                    break;
                                case error.TIMEOUT:
                                    msg = "Waktu permintaan lokasi habis.";
                                    break;
                                default:
                                    msg = "Terjadi kesalahan yang tidak diketahui.";
                            }
                            alert(msg);
                        }, {
                            enableHighAccuracy: true,
                            timeout: 8000,
                            maximumAge: 10000 // Menggunakan data cache jika tersedia dalam 10 detik terakhir
                        });
                    } else {
                        alert('Browser Anda tidak mendukung fitur lokasi.');
                    }
                }
            }));
        });
    </script>
@endpush
