(function () {
    const canvas = document.getElementById('revenueByDateChart');
    const data = window.__revenueByDate || [];

    if (!canvas || !data.length) return;

    const ctx = canvas.getContext('2d');
    const width = canvas.width = canvas.offsetWidth;
    const height = canvas.height = 280;

    const padding = { top: 20, right: 20, bottom: 55, left: 55 };
    const chartW = width - padding.left - padding.right;
    const chartH = height - padding.top - padding.bottom;

    const values = data.map(d => Number(d.total || 0));
    const labels = data.map(d => d.travel_date || '');
    const maxVal = Math.max(...values, 1);
    const barGap = 12;
    const barW = Math.max(14, (chartW - barGap * (values.length - 1)) / values.length);

    ctx.clearRect(0, 0, width, height);

    // axis
    ctx.strokeStyle = '#9ca3af';
    ctx.lineWidth = 1;
    ctx.beginPath();
    ctx.moveTo(padding.left, padding.top);
    ctx.lineTo(padding.left, padding.top + chartH);
    ctx.lineTo(padding.left + chartW, padding.top + chartH);
    ctx.stroke();

    // bars
    values.forEach((v, i) => {
        const h = (v / maxVal) * (chartH - 10);
        const x = padding.left + i * (barW + barGap);
        const y = padding.top + chartH - h;

        ctx.fillStyle = '#3c8dbc';
        ctx.fillRect(x, y, barW, h);

        // value
        ctx.fillStyle = '#374151';
        ctx.font = '11px Arial';
        ctx.textAlign = 'center';
        ctx.fillText(Math.round(v / 1000) + 'k', x + barW / 2, y - 4);

        // label
        const lb = labels[i].slice(5);
        ctx.save();
        ctx.translate(x + barW / 2, padding.top + chartH + 14);
        ctx.rotate(-Math.PI / 6);
        ctx.fillStyle = '#6b7280';
        ctx.fillText(lb, 0, 0);
        ctx.restore();
    });
})();
