<div class="modal fade" id="details-topic">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header-matla">
                <h4 class="modal-title">
                    <i class="fas fa-newspaper"></i>
                    {{ __('Topic Details') }}
                </h4>

                <button type="button" class="close close-details-topic" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="card-body p-0 topic-details-container">
                    @include('workspace.topics.data')
                </div>
            </div>
        </div>
    </div>
</div>
