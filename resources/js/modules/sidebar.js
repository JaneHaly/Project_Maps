export function initSidebar() {
    const sidebar = document.querySelector('[data-sidebar]');
    const expandBtn = document.querySelector('[data-sidebar-expand]');
    if (!sidebar) return;

    // Sembunyikan / tampilkan sidebar
    document.querySelectorAll('[data-sidebar-toggle], [data-sidebar-expand]').forEach((btn) =>
        btn.addEventListener('click', () => {
            const hide = !sidebar.classList.contains('hidden');
            sidebar.classList.toggle('hidden', hide);
            expandBtn?.classList.toggle('hidden', !hide);
            expandBtn?.classList.toggle('flex', hide);
        })
    );
}
