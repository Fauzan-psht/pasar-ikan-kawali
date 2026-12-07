<div class="modal fade" id="loadingOverlay" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 bg-transparent">
            <div class="modal-body d-flex flex-column align-items-center">
                <div class="spinner-border text-primary mb-3" role="status" style="width: 4rem; height:4rem;"></div>
                <h5 class="text-primary" id="loadingMessage">Memproses...</h5>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    window.showLoading = function(msg){
        const el = document.getElementById('loadingMessage');
        if (msg) el.textContent = msg;
        const modal = new bootstrap.Modal(document.getElementById('loadingOverlay'));
        modal.show();
    };
    window.hideLoading = function(){
        const modal = bootstrap.Modal.getInstance(document.getElementById('loadingOverlay'));
        if (modal) modal.hide();
    };
</script>
@endpush