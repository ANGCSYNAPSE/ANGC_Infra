/* Share fresh CSRF tokens across reminder and user-management actions. */
window.UserAdminActions = {
    init(name, hash, refreshUrl) {
        this.name = name;
        this.hash = hash;
        this.refreshUrl = refreshUrl;
    },
    sync(data) {
        const csrf = data && data.csrf;
        const hash = data && (data.csrfHash || data.csrf_hash ||
            (typeof csrf === 'string' ? csrf : csrf && csrf.csrf_hash));
        if (!hash) return;
        this.hash = hash;
        document.querySelectorAll('input[type="hidden"]').forEach(input => {
            if (input.name === this.name) input.value = hash;
        });
    },
    async post(url, payload, retried = false) {
        const response = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify({ ...payload, [this.name]: this.hash })
        });
        // A CSRF rejection happens before the action. Only this failure is safe to retry.
        if (response.status === 403 && !retried) {
            const tokenResponse = await fetch(this.refreshUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }, cache: 'no-store'
            });
            if (!tokenResponse.ok) throw new Error('Please reload the page and sign in again.');
            this.sync(await tokenResponse.json());
            return this.post(url, payload, true);
        }
        const data = await response.json();
        this.sync(data);
        if (!response.ok) throw new Error(data.message || 'Request failed. Please reload the page.');
        return data;
    }
};
