<div class="modal fade" id="details-news">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header-matla">
                <h4 class="modal-title">
                    <i class="fas fa-newspaper"></i>
                    {{ __('News Details') }}
                </h4>

                <button type="button" class="close close-details-news" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="card-body p-0 news-details-container">
                    @include('workspace.news.data')
                </div>
            </div>
        </div>
    </div>
</div>
