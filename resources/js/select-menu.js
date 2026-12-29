// Dropdown bergaya sendiri. <select> asli tetap memegang nilai, validasi, dan x-model.
const MENU_HEIGHT = 320;
const GAP = 6;

export default () => ({
    open: false,
    active: -1,
    value: '',
    label: '',
    isPlaceholder: false,
    options: [],
    typed: '',
    typedTimer: null,
    follow: null,

    init() {
        const { select, button } = this.$refs;

        this.sync();
        select.addEventListener('change', () => this.sync());
        // Label dan pesan validasi browser memfokuskan select asli
        select.addEventListener('focus', () => button.focus());

        // Menunggu x-model dan label dinamis selesai mengisi nilainya
        this.$nextTick(() => {
            this.sync();
            button.setAttribute('aria-label', this.labelText());
        });

        ['aria-describedby', 'aria-invalid'].forEach((name) => {
            if (select.hasAttribute(name)) {
                button.setAttribute(name, select.getAttribute(name));
            }
        });

        this.follow = (event) => {
            if (event.target !== this.$refs.list) {
                this.place();
            }
        };
    },

    destroy() {
        this.hide();
    },

    labelText() {
        return [...(this.$refs.select.labels[0]?.childNodes ?? [])]
            .filter((node) => !node.contains(this.$root))
            .map((node) => node.textContent)
            .join(' ')
            .replace(/\s+/g, ' ')
            .trim();
    },

    sync() {
        const select = this.$refs.select;

        this.value = select.value;
        this.label = select.selectedOptions[0]?.text ?? '';
        this.isPlaceholder = select.required && select.value === '';
    },

    // Pilihan kosong pada isian wajib hanya petunjuk, jadi tidak ikut tampil di menu
    read() {
        const select = this.$refs.select;
        let group = null;

        this.options = [...select.options]
            .filter((option) => !option.disabled && !option.closest('optgroup')?.disabled && !(select.required && option.value === ''))
            .map((option) => {
                const name = option.closest('optgroup')?.label ?? null;
                const startsGroup = name !== null && name !== group;
                group = name;

                return { value: option.value, label: option.text, group: name, startsGroup };
            });
    },

    show() {
        this.sync();
        this.read();
        this.open = true;
        this.place();
        this.$refs.list.showPopover();
        window.addEventListener('scroll', this.follow, true);
        window.addEventListener('resize', this.follow);
        this.move(Math.max(0, this.options.findIndex((option) => option.value === this.value)));
    },

    hide() {
        if (!this.open) {
            return;
        }

        this.open = false;
        this.$refs.list.hidePopover();
        window.removeEventListener('scroll', this.follow, true);
        window.removeEventListener('resize', this.follow);
    },

    // Menu berada di lapisan teratas, jadi posisinya dihitung dari tombolnya
    place() {
        const box = this.$refs.button.getBoundingClientRect();
        const below = window.innerHeight - box.bottom - GAP * 2;
        const above = box.top - GAP * 2;
        const upwards = below < MENU_HEIGHT && above > below;

        Object.assign(this.$refs.list.style, {
            transformOrigin: upwards ? 'bottom' : 'top',
            left: `${box.left}px`,
            width: `${box.width}px`,
            maxHeight: `${Math.min(MENU_HEIGHT, upwards ? above : below)}px`,
            top: upwards ? 'auto' : `${box.bottom + GAP}px`,
            bottom: upwards ? `${window.innerHeight - box.top + GAP}px` : 'auto',
        });
    },

    move(index) {
        this.active = Math.min(Math.max(index, 0), this.options.length - 1);
        this.$nextTick(() => this.$refs.list.querySelectorAll('[role=option]')[this.active]?.scrollIntoView({ block: 'nearest' }));
    },

    choose(index) {
        const option = this.options[index];

        this.hide();

        if (option && option.value !== this.$refs.select.value) {
            this.$refs.select.value = option.value;
            this.$refs.select.dispatchEvent(new Event('change', { bubbles: true }));
        }
    },

    // Mengetik huruf melompat ke pilihan yang diawali huruf itu, seperti select biasa
    find(letter) {
        clearTimeout(this.typedTimer);
        this.typedTimer = setTimeout(() => { this.typed = ''; }, 600);
        this.typed += letter.toLowerCase();

        const index = this.options.findIndex((option) => option.label.toLowerCase().startsWith(this.typed));

        if (index >= 0) {
            this.move(index);
        }
    },

    key(event) {
        if (event.ctrlKey || event.metaKey || event.altKey) {
            return;
        }

        const isLetter = event.key.length === 1 && event.key !== ' ';

        if (!this.open) {
            if (['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(event.key) || isLetter) {
                event.preventDefault();
                this.show();

                if (isLetter) {
                    this.find(event.key);
                }
            }

            return;
        }

        const actions = {
            ArrowDown: () => this.move(this.active + 1),
            ArrowUp: () => this.move(this.active - 1),
            Home: () => this.move(0),
            End: () => this.move(this.options.length - 1),
            Enter: () => this.choose(this.active),
            ' ': () => this.choose(this.active),
            Escape: () => this.hide(),
        };

        if (event.key === 'Tab') {
            this.hide();
        } else if (actions[event.key] || isLetter) {
            event.preventDefault();
            (actions[event.key] ?? (() => this.find(event.key)))();
        }
    },
});
