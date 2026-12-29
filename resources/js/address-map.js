// Form alamat: pilih titik lewat pencarian, lokasi perangkat, atau klik di peta.
const DEFAULT_CENTER = [3.5952, 98.6722];
const NOMINATIM = 'https://nominatim.openstreetmap.org';

export default ({ open, latitude, longitude, address }) => {
    // Objek Leaflet disimpan di luar state Alpine karena tidak boleh dibungkus proxy.
    let leaflet = null;
    let map = null;
    let marker = null;
    let request = null;

    return {
        open,
        latitude,
        longitude,
        address,
        addressEdited: address.trim() !== '',
        query: '',
        results: [],
        status: 'Klik peta atau geser pin untuk menentukan titik jemput.',

        init() {
            if (this.open) {
                this.loadMap();
            }
        },

        show() {
            this.open = true;
            this.$nextTick(() => {
                document.getElementById('label').focus();
                this.loadMap();
            });
        },

        async loadMap() {
            if (map) {
                map.invalidateSize();

                return;
            }

            try {
                [{ default: leaflet }] = await Promise.all([import('leaflet'), import('leaflet/dist/leaflet.css')]);
            } catch {
                this.status = 'Peta gagal dimuat. Alamat tetap bisa diisi manual.';

                return;
            }

            const hasPoint = this.latitude !== '' && this.longitude !== '';
            map = leaflet.map(this.$refs.peta).setView(hasPoint ? [this.latitude, this.longitude] : DEFAULT_CENTER, hasPoint ? 17 : 13);
            leaflet.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
            // Peta bisa dibuat sebelum formnya selesai tampil, jadi ukurannya selalu diikuti.
            new ResizeObserver(() => map.invalidateSize()).observe(this.$refs.peta);
            map.on('click', ({ latlng }) => this.setPoint(latlng.lat, latlng.lng));

            if (hasPoint) {
                this.setPoint(Number(this.latitude), Number(this.longitude), { reverse: false });
            }
        },

        setPoint(lat, lng, { zoom = null, reverse = true } = {}) {
            this.latitude = lat.toFixed(7);
            this.longitude = lng.toFixed(7);
            this.status = 'Titik jemput sudah dipilih.';

            if (map) {
                if (marker) {
                    marker.setLatLng([lat, lng]);
                } else {
                    const icon = leaflet.divIcon({ className: 'pin-peta', iconSize: [32, 32], iconAnchor: [16, 38] });
                    marker = leaflet.marker([lat, lng], { draggable: true, icon, alt: 'Titik jemput' }).addTo(map);
                    marker.on('dragend', () => this.setPoint(marker.getLatLng().lat, marker.getLatLng().lng));
                }

                if (zoom) {
                    map.setView([lat, lng], zoom);
                }
            }

            if (reverse) {
                this.fillAddress(lat, lng);
            }
        },

        async fillAddress(lat, lng) {
            if (this.addressEdited) {
                return;
            }

            request?.abort();
            request = new AbortController();
            this.status = 'Mencari nama alamat.';

            try {
                const response = await fetch(`${NOMINATIM}/reverse?format=jsonv2&accept-language=id&lat=${lat}&lon=${lng}`, { signal: request.signal });

                if (!response.ok) {
                    throw new Error('reverse');
                }

                const { display_name: name } = await response.json();

                if (name && !this.addressEdited) {
                    this.address = name;
                }

                this.status = 'Titik jemput sudah dipilih.';
            } catch (error) {
                if (error.name !== 'AbortError') {
                    this.status = 'Titik dipilih, tetapi nama alamat tidak ditemukan. Silakan isi manual.';
                }
            }
        },

        async search() {
            const query = this.query.trim();

            if (query.length < 3) {
                this.status = 'Ketik minimal 3 huruf untuk mencari.';

                return;
            }

            this.status = 'Mencari lokasi.';

            try {
                const response = await fetch(`${NOMINATIM}/search?format=jsonv2&limit=5&countrycodes=id&accept-language=id&q=${encodeURIComponent(query)}`);

                if (!response.ok) {
                    throw new Error('search');
                }

                this.results = await response.json();
                this.status = this.results.length ? `${this.results.length} lokasi ditemukan. Pilih salah satu.` : 'Lokasi tidak ditemukan. Coba kata lain atau klik di peta.';
            } catch {
                this.status = 'Pencarian gagal. Coba lagi atau klik di peta.';
            }
        },

        choose(result) {
            this.results = [];
            this.setPoint(Number(result.lat), Number(result.lon), { zoom: 17, reverse: false });

            if (!this.addressEdited) {
                this.address = result.display_name;
            }

            document.getElementById('full-address').focus();
        },

        locate() {
            if (!navigator.geolocation) {
                this.status = 'Browser ini tidak mendukung deteksi lokasi.';

                return;
            }

            this.status = 'Mengambil lokasi.';
            navigator.geolocation.getCurrentPosition(
                ({ coords }) => this.setPoint(coords.latitude, coords.longitude, { zoom: 17 }),
                () => { this.status = 'Lokasi tidak bisa diambil. Izinkan akses lokasi atau cari manual.'; },
                { enableHighAccuracy: true, timeout: 10000 },
            );
        },
    };
};
