(() => {
    const canvas = document.getElementById('canvas-container');
    if (!canvas) return;
    let drag = null;
    let suppressClick = false;
    canvas.addEventListener('pointerdown', event => {
        if (event.pointerType === 'touch' || event.button !== 0 || event.target.closest('a, button, input, select, textarea')) return;
        drag = { id: event.pointerId, x: event.clientX, y: event.clientY, left: canvas.scrollLeft, top: canvas.scrollTop, moved: false };
    });
    canvas.addEventListener('pointermove', event => {
        if (!drag || event.pointerId !== drag.id) return;
        const dx = event.clientX - drag.x, dy = event.clientY - drag.y;
        if (!drag.moved && Math.hypot(dx, dy) < 5) return;
        if (!drag.moved) {
            drag.moved = true;
            canvas.setPointerCapture(event.pointerId);
            canvas.classList.add('is-panning');
        }
        event.preventDefault();
        canvas.scrollLeft = drag.left - dx;
        canvas.scrollTop = drag.top - dy;
    });
    const stop = event => {
        if (!drag || event.pointerId !== drag.id) return;
        suppressClick = drag.moved;
        drag = null;
        canvas.classList.remove('is-panning');
        if (canvas.hasPointerCapture(event.pointerId)) canvas.releasePointerCapture(event.pointerId);
        setTimeout(() => { suppressClick = false; }, 0);
    };
    window.addEventListener('pointerup', stop);
    window.addEventListener('pointercancel', stop);
    canvas.addEventListener('lostpointercapture', stop);
    canvas.addEventListener('click', event => {
        if (!suppressClick) return;
        event.preventDefault();
        event.stopImmediatePropagation();
        suppressClick = false;
    }, true);
    canvas.addEventListener('dragstart', event => { event.preventDefault(); });
    canvas.addEventListener('keydown', event => {
        if (event.target !== canvas) return;
        const steps = { ArrowLeft: [-80, 0], ArrowRight: [80, 0], ArrowUp: [0, -80], ArrowDown: [0, 80] };
        const step = steps[event.key];
        if (!step) return;
        event.preventDefault();
        canvas.scrollBy(step[0], step[1]);
    });
})();
