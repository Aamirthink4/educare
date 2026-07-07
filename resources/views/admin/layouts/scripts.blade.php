<!-- jQuery (FIRST) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Popper -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"></script>

<!-- OverlayScrollbars -->
<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.0/browser/overlayscrollbars.browser.es6.min.js">
</script>

<!-- AdminLTE (LOAD ONLY ONE) -->
<script src="{{ asset('adminlte/js/adminlte.min.js') }}"></script>

<!-- OverlayScrollbars Init -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarWrapper = document.querySelector('.sidebar-wrapper');

        if (sidebarWrapper && window.OverlayScrollbarsGlobal) {
            OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                scrollbars: {
                    theme: 'os-theme-light',
                    autoHide: 'leave',
                    clickScroll: true,
                },
            });
        }
    });
</script>

<!-- SortableJS (OPTIONAL) -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>
    const sortableEl = document.querySelector('.connectedSortable');
    if (sortableEl) {
        new Sortable(sortableEl, {
            group: 'shared',
            handle: '.card-header',
        });

        document.querySelectorAll('.connectedSortable .card-header')
            .forEach(el => el.style.cursor = 'move');
    }
</script>
