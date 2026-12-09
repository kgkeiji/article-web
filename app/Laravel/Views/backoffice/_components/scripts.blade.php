<!-- Bootstrap JS via CDN (optional, for dynamic components) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
</script>
{{-- swal --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Expand a collapsed CMS panel when the browser blocks submission on a hidden field.
    document.addEventListener('invalid', function (event) {
        const panel = event.target.closest('.collapse');
        if (panel && window.bootstrap) {
            bootstrap.Collapse.getOrCreateInstance(panel, { toggle: false }).show();
        }
    }, true);
</script>
