// Form pesanan: nota ikut berubah. Harga selalu dihitung server supaya hanya ada satu rumus.
export default ({ url, product, quantity, pickup, delivery, services }) => ({
    product,
    quantity,
    pickup,
    delivery,
    total: '',
    message: '',
    timer: null,
    request: null,

    get service() {
        return services[this.product] ?? {};
    },

    init() {
        this.$watch('product', () => this.schedule());
        this.$watch('quantity', () => this.schedule());
        this.$watch('pickup', (value) => {
            if (value && this.delivery < value) {
                this.delivery = value;
            }
        });
        this.schedule();
    },

    schedule() {
        clearTimeout(this.timer);
        this.request?.abort();
        this.total = '';
        this.message = '';

        if (String(this.quantity).trim() !== '') {
            this.timer = setTimeout(() => this.estimate(), 300);
        }
    },

    async estimate() {
        const request = new AbortController();
        this.request = request;

        try {
            const query = new URLSearchParams({ product_id: this.product, quantity: this.quantity });
            const response = await fetch(`${url}?${query}`, { signal: request.signal, headers: { Accept: 'application/json' } });
            const data = await response.json();

            if (request.signal.aborted) {
                return;
            }

            if (response.ok) {
                this.total = data.formatted;
            } else {
                this.message = data.errors?.quantity?.[0] ?? 'Perkiraan belum bisa dihitung. Pesanan tetap bisa dikirim.';
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                this.message = 'Perkiraan belum bisa dihitung. Pesanan tetap bisa dikirim.';
            }
        }
    },

    tanggal(value) {
        const date = new Date(`${value}T00:00:00`);

        return Number.isNaN(date.getTime()) ? 'Belum dipilih' : date.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long' });
    },
});
