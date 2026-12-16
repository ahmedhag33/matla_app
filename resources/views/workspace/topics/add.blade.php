<div class="modal fade" id="add-topic">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header-matla">
                <h4 class="modal-title">
                    <i class="fas fa-newspaper"></i>
                    {{ __('Add Topic') }}
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="card-body p-0">
                    <div class="bs-stepper">
                        <div class="bs-stepper-header" role="tablist">
                            <div class="step" data-target="#content-and-details-part">
                                <button type="button" class="step-trigger" role="tab"
                                    aria-controls="content-and-details-part" id="content-and-details-part-trigger">
                                    <span class="bs-stepper-circle-matla">1</span>
                                    <span class="bs-stepper-label">{{ __('Content And Details') }}</span>
                                </button>
                            </div>
                            <div class="line"></div>
                            <div class="step" data-target="#recourses-part">
                                <button type="button" class="step-trigger" role="tab"
                                    aria-controls="recourses-part" id="recourses-part-trigger">
                                    <span class="bs-stepper-circle-matla">2</span>
                                    <span class="bs-stepper-label">{{ __('Recourses') }}</span>
                                </button>
                            </div>
                            <div class="line"></div>
                            <div class="step" data-target="#attachments-part">
                                <button type="button" class="step-trigger" role="tab"
                                    aria-controls="attachments-part" id="attachments-part-trigger">
                                    <span class="bs-stepper-circle-matla">3</span>
                                    <span class="bs-stepper-label">{{ __('Attachments') }}</span>
                                </button>
                            </div>
                        </div>
                        <form id="add-topic-form">
                            @csrf
                            <div class="bs-stepper-content">
                                @include('workspace.topics.forms.content-and-details-part')
                                @include('workspace.topics.forms.recourses-part')
                                @include('workspace.topics.forms.attachments-part')
                            </div>
                        </form>
                        <div id="add-topic-loading" class="spinner-grow text-dark" role="status"
                            style="display: none;">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
