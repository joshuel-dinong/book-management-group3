// ============================================================================
// ASSIGNED TO: EVANGELISTA, WILM AAROS A.
// BRANCH: feature/delete-book & feature/ui-styling (Issue #7)
// TASK: Add delete confirmation prompt and client-side form helpers.
// ============================================================================
// Confirmation prompt: any form or link with data-confirm asks first.
document.addEventListener('submit', function (e) {
    const msg = e.target.dataset.confirm;
    if (msg && !confirm(msg)) e.preventDefault();
});
document.addEventListener('click', function (e) {
    const link = e.target.closest('a[data-confirm]');
    if (link && !confirm(link.dataset.confirm)) e.preventDefault();
});

// Client-side helper: block empty required fields (trimmed).
document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        for (const f of form.querySelectorAll('[required]')) {
            if (!f.value.trim()) {
                alert('Please fill in: ' + (f.name || 'required field'));
                f.focus();
                e.preventDefault();
                return;
            }
        }
    });
});

// Auto-hide alerts after 4 seconds.
document.querySelectorAll('.alert').forEach(function (a) {
    setTimeout(function () { a.style.display = 'none'; }, 4000);
});