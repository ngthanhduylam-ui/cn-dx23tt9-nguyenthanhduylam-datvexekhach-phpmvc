(function () {
    const layout = document.getElementById('bus-layout');
    const seatInput = document.getElementById('selected-seats');
    const seatText = document.getElementById('selected-seat-text');
    const form = document.getElementById('booking-form');

    if (!layout || !seatInput || !seatText || !form) return;

    const selected = new Set();

    // restore old selected seats if validation fail previously
    const oldValue = (seatInput.value || '').trim();
    if (oldValue) {
        oldValue.split(',').map(v => parseInt(v, 10)).filter(v => !Number.isNaN(v)).forEach(v => selected.add(v));
    }

    const updateUI = () => {
        const values = Array.from(selected).sort((a, b) => a - b);
        seatInput.value = values.join(',');
        seatText.textContent = values.length ? values.join(', ') : '(chưa chọn)';

        layout.querySelectorAll('.seat').forEach(btn => {
            const seatNo = parseInt(btn.dataset.seat || '0', 10);
            if (selected.has(seatNo)) {
                btn.classList.add('selected');
            } else {
                btn.classList.remove('selected');
            }
        });
    };

    layout.addEventListener('click', (e) => {
        const btn = e.target.closest('.seat');
        if (!btn || btn.disabled) return;

        const seatNo = parseInt(btn.dataset.seat || '0', 10);
        if (!seatNo) return;

        if (selected.has(seatNo)) selected.delete(seatNo);
        else selected.add(seatNo);

        updateUI();
    });

    form.addEventListener('submit', (e) => {
        if (selected.size === 0) {
            e.preventDefault();
            alert('Vui lòng chọn ít nhất 1 ghế trước khi đặt vé.');
        }
    });

    updateUI();
})();
