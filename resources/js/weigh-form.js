import { ESTIMATE_FAILED, fetchEstimate } from './price-estimate';

// Panel timbang: satu layanan utama ditambah beberapa baris satuan.
export default ({ url, units, lines }) => ({
    lines: lines.map((line, index) => ({ ...line, key: index, subtotal: '' })),
    nextKey: lines.length,
    total: '',
    message: '',
    timer: null,
    request: null,

    init() {
        this.schedule();
    },

    unit(line) {
        return units[line.product_id] ?? '';
    },

    add(productId) {
        const key = this.nextKey++;
        this.lines.push({ key, product_id: productId, quantity: '1', subtotal: '' });
        this.schedule();
        this.$nextTick(() => this.$root.querySelector(`[data-baris="${key}"] select`)?.focus());
    },

    remove(key) {
        this.lines = this.lines.filter((line) => line.key !== key);
        this.schedule();
        this.$nextTick(() => this.$refs.tambah?.focus());
    },

    schedule() {
        clearTimeout(this.timer);
        this.request?.abort();
        this.total = '';
        this.message = '';
        this.lines.forEach((line) => { line.subtotal = ''; });

        if (this.lines.every((line) => String(line.quantity).trim() !== '')) {
            this.timer = setTimeout(() => this.estimate(), 300);
        }
    },

    async estimate() {
        const request = new AbortController();
        this.request = request;

        try {
            const result = await fetchEstimate(url, this.lines, request.signal);

            if (request.signal.aborted) {
                return;
            }

            if (result.ok) {
                this.total = result.total;
                this.lines.forEach((line, index) => { line.subtotal = result.lines[index]; });
            } else {
                this.message = result.message;
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                this.message = ESTIMATE_FAILED;
            }
        }
    },
});
