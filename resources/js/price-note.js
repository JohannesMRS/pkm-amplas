import { ESTIMATE_FAILED, fetchEstimate } from './price-estimate';

// Nota di landing page: pilih layanan, ubah jumlah, harganya dihitung server.
export default ({ url, product, minWeight, services }) => ({
    product,
    quantity: '',
    total: '',
    error: '',
    loading: false,
    timer: null,
    request: null,

    get service() {
        return services[this.product];
    },

    get amount() {
        return Number(String(this.quantity).trim().replace(',', '.')) || 0;
    },

    get note() {
        if (this.error) {
            return this.error;
        }

        if (this.service.pieces) {
            return `Dihitung per ${this.service.unit}.`;
        }

        const extra = Math.round((this.amount - minWeight) * 100) / 100;

        return extra > 0 ? `Termasuk ${extra.toLocaleString('id-ID')} kg tambahan.` : `Sampai ${minWeight} kg harganya tetap sama.`;
    },

    init() {
        this.reset();
        this.$watch('product', (value, previous) => {
            if (services[value].pieces !== services[previous].pieces) {
                this.reset();
            }

            this.schedule();
        });
        this.$watch('quantity', () => this.schedule());
    },

    reset() {
        this.quantity = this.service.pieces ? '1' : String(minWeight);
        this.total = this.service.base;
    },

    step(change) {
        this.quantity = String(Math.min(999, Math.max(1, Math.round((this.amount + change) * 100) / 100))).replace('.', ',');
    },

    schedule() {
        clearTimeout(this.timer);
        this.request?.abort();
        this.loading = true;
        this.timer = setTimeout(() => this.estimate(), 250);
    },

    async estimate() {
        const request = new AbortController();
        this.request = request;

        try {
            const result = await fetchEstimate(url, [{ product_id: this.product, quantity: this.quantity }], request.signal);

            if (request.signal.aborted) {
                return;
            }

            this.total = result.ok ? result.total : '–';
            this.error = result.ok ? '' : this.explain(result.message);
        } catch (error) {
            if (request.signal.aborted) {
                return;
            }

            this.total = '–';
            this.error = this.explain(ESTIMATE_FAILED);
        }

        this.loading = false;
    },

    explain(message) {
        return message === ESTIMATE_FAILED ? 'Perkiraan belum bisa dihitung. Coba lagi sebentar.' : message;
    },
});
