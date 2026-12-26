/* Prepare admin document uploads within the server's limits. */
window.AdminUserUpload = {
    async prepare(form, limits) {
        const data = new FormData(form);
        const entries = [...data.entries()].filter(([, value]) => value instanceof File && value.size > 0);
        const total = entries.reduce((sum, [, file]) => sum + file.size, 0);
        // Reserve room for text fields and multipart headers.
        const budget = limits.post > 0 ? Math.max(0, limits.post - 128 * 1024) : Infinity;
        const target = Math.min(limits.file || Infinity, budget / Math.max(entries.length, 1));
        for (const [field, file] of entries) {
            if (file.size <= target && total <= budget) continue;
            if (!/^image\/(png|jpeg|webp)$/.test(file.type)) {
                throw new Error(file.name + ' exceeds the upload limit. Select a smaller file. Large JPG, PNG and WebP images can be optimized automatically.');
            }
            const url = URL.createObjectURL(file);
            try {
                const img = new Image();
                await new Promise((resolve, reject) => {
                    img.onload = resolve;
                    img.onerror = () => reject(new Error('Cannot read ' + file.name + '. Please select a valid image.'));
                    img.src = url;
                });
                const canvas = document.createElement('canvas');
                const scale = Math.min(1, 2400 / Math.max(img.naturalWidth, img.naturalHeight));
                canvas.width = Math.round(img.naturalWidth * scale);
                canvas.height = Math.round(img.naturalHeight * scale);
                const context = canvas.getContext('2d');
                context.fillStyle = '#fff';
                context.fillRect(0, 0, canvas.width, canvas.height);
                context.drawImage(img, 0, 0, canvas.width, canvas.height);
                let blob;
                for (const quality of [0.92, 0.85, 0.75]) {
                    blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', quality));
                    if (blob && blob.size <= target) break;
                }
                if (!blob || blob.size > target) throw new Error(file.name + ' is too large. Please upload a smaller image.');
                data.set(field, blob, file.name.replace(/\.[^.]+$/, '') + '.jpg');
            } finally {
                URL.revokeObjectURL(url);
            }
        }
        return data;
    },
    refresh(response) {
        if (!response || !response.csrfName || !response.csrfHash) return;
        document.querySelectorAll('input[type="hidden"]').forEach(input => {
            if (input.name === response.csrfName) input.value = response.csrfHash;
        });
    },
    error(xhr) {
        this.refresh(xhr.responseJSON);
        if (xhr.responseJSON && xhr.responseJSON.message) return xhr.responseJSON.message;
        if (xhr.status === 413) return 'The selected files exceed the server upload limit. Please select smaller images.';
        if (xhr.status === 403) return 'Your security token has expired. Reload the page and try again.';
        return 'The server could not save this update. Reload the page and try again; if it continues, contact the administrator.';
    }
};
