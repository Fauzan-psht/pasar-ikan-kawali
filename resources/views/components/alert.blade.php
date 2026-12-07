<div class="toast align-items-center text-bg-success border-0 position-fixed top-50 start-50 translate-middle" id="posToast" role="alert" aria-live="assertive" aria-atomic="true" style="z-index:1055;">
  <div class="d-flex">
    <div class="toast-body" id="toastMessage"></div>
    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
  </div>
</div>

@push('scripts')
<script>
    window.showToast = function(message, variant='success'){
        const toastEl = document.getElementById('posToast');
        toastEl.classList.remove('text-bg-success','text-bg-danger','text-bg-warning');
        toastEl.classList.add('text-bg-'+variant);
        document.getElementById('toastMessage').textContent = message;
        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    };
</script>
@endpush