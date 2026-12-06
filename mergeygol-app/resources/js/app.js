document.querySelectorAll('.jornada-selector details').forEach((details) => {
    details.addEventListener('toggle', () => {
        if (!details.open) return;
        document.querySelectorAll('.jornada-selector details').forEach((other) => {
            if (other !== details) other.open = false;
        });
    });
});
