<div class="modal fade" id="movieDetailModal" tabindex="-1" aria-labelledby="movieDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="movieDetailModalLabel">Detail Film</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <img id="modalPoster" src="" class="img-fluid rounded shadow-sm" alt="Poster">
                    </div>
                    <div class="col-md-8">
                        <h3 id="modalMovieTitle" class="fw-bold"></h3>
                        <p class="mb-1"><strong>Sutradara:</strong> <span id="modalDirector"></span></p>
                        <p><strong>Tanggal Rilis:</strong> <span id="modalRelease"></span></p>

                        <p class="text-muted small">Ditambahkan oleh: <strong id="modalUser"></strong></p>
                        
                        <hr>
                        <p id="modalDescription"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>