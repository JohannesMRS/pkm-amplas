import { ESTIMATE_FAILED, fetchEstimate } from './price-estimate';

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
            const result = await fetchEstimate(url, [{ product_id: this.product, quantity: this.quantity }], request.signal);

            if (request.signal.aborted) {
                return;
            }

            if (result.ok) {
                this.total = result.total;
            } else {
                this.message = result.message;
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                this.message = ESTIMATE_FAILED;
            }
        }
    },

    tanggal(value) {
        const date = new Date(`${value}T00:00:00`);

        return Number.isNaN(date.getTime()) ? 'Belum dipilih' : date.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long' });
    },
});
