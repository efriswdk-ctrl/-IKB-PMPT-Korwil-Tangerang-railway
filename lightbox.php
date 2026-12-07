<!-- Lightbox: klik foto untuk memperbesar -->
<div class="modal fade lightbox" id="lightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            <div class="modal-body">
                <img src="" alt="" id="lightboxImg">
                <div class="cap" id="lightboxCap"></div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('lightboxModal');
    if (!modalEl) return;
    var modal = new bootstrap.Modal(modalEl);
    document.querySelectorAll('[data-lightbox]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            e.preventDefault();
            document.getElementById('lightboxImg').src = el.getAttribute('data-lightbox');
            document.getElementById('lightboxImg').alt = el.getAttribute('data-caption') || '';
            document.getElementById('lightboxCap').textContent = el.getAttribute('data-caption') || '';
            modal.show();
        });
    });
});
</script>
