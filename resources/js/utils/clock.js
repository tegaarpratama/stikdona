export function initClock(elementId) {
    const el = document.getElementById(elementId);
    if (!el) return;

    function updateClock() {
        const now = new Date();
        const formatter = new Intl.DateTimeFormat('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            timeZone: 'Asia/Jakarta'
        });
        
        el.textContent = `${formatter.format(now).replace(/\./g, ':')} WIB`;
    }

    updateClock();
    setInterval(updateClock, 1000);
}
