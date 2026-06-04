// ===== SERVICES ACCORDION =====

function toggleRow(row) {
    const wasOpen = row.classList.contains('open');
    document.querySelectorAll('.srv-row.open').forEach(r => r.classList.remove('open'));
    if (!wasOpen) row.classList.add('open');
}