import Alpine from 'alpinejs';

/** Copy text to the clipboard, with a fallback for non-secure (http) origins. */
window.copyText = async (text) => {
    try {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
            return true;
        }
    } catch (e) { /* fall through */ }
    const ta = document.createElement('textarea');
    ta.value = text;
    ta.setAttribute('readonly', '');
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    let ok = false;
    try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
    document.body.removeChild(ta);
    return ok;
};

/** Admin dashboard: vote-tally modal that loads live results over JSON. */
Alpine.data('tallyModal', () => ({
    open: false,
    loading: false,
    error: null,
    data: null,
    url: null,
    timer: null,
    async show(url) {
        this.url = url;
        this.open = true;
        this.data = null;
        await this.load();
        clearInterval(this.timer);
        // Refresh live tallies every 10s while an active election is being viewed.
        this.timer = setInterval(() => {
            if (this.open && this.data?.status === 'active') this.load(true);
        }, 10000);
    },
    async load(silent = false) {
        if (!silent) this.loading = true;
        this.error = null;
        try {
            const res = await fetch(this.url, { headers: { Accept: 'application/json' } });
            if (!res.ok) throw new Error(`Request failed (${res.status})`);
            this.data = await res.json();
        } catch (e) {
            this.error = 'Could not load the vote tally. ' + e.message;
        } finally {
            this.loading = false;
        }
    },
    close() {
        this.open = false;
        clearInterval(this.timer);
    },
}));

/** Voter ballot: track selections and show a review step before submitting. */
Alpine.data('ballot', (positions) => ({
    positions,
    selections: {},
    reviewing: false,
    submitting: false,
    get completed() {
        return this.positions.filter((p) => this.selections[p.id]).length;
    },
    get allSelected() {
        return this.completed === this.positions.length;
    },
    candidateFor(position) {
        return position.candidates.find((c) => String(c.id) === String(this.selections[position.id]));
    },
    review() {
        if (!this.allSelected) {
            const missing = this.positions.find((p) => !this.selections[p.id]);
            document.getElementById(`position-${missing.id}`)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            return;
        }
        this.reviewing = true;
    },
}));

/** Image input with a live preview. */
Alpine.data('photoPicker', (initialUrl = null) => ({
    preview: initialUrl,
    original: initialUrl,
    removed: false,
    error: null,
    pick(event) {
        const file = event.target.files[0];
        this.error = null;
        if (!file) { this.preview = this.original; return; }
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            this.error = 'Please choose a JPG, PNG or WEBP image.';
            event.target.value = '';
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            this.error = 'The photo may not be larger than 2 MB.';
            event.target.value = '';
            return;
        }
        this.removed = false;
        this.preview = URL.createObjectURL(file);
    },
    clear() {
        this.$refs.input.value = '';
        this.preview = null;
        this.removed = !!this.original;
    },
}));

window.Alpine = Alpine;
Alpine.start();
