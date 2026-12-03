<div class="modal fade" id="add-news">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header-matla">
                <h4 class="modal-title">
                    <i class="fas fa-newspaper"></i>
                    {{ __('Add News') }}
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
                        <form id="add-news-form">
                            @csrf
                            <div class="bs-stepper-content">
                                <div id="content-and-details-part" class="content active" role="tabpanel"
                                    aria-labelledby="content-and-details-part-trigger">
                                    <h5>{{ __('Content And Details') }}</h5>
                                    <div class="step-navigation">
                                        <a class="btn btn-matla btn-next-step" data-step="1" onclick="stepper.next();">
                                            <span>{{ __('Next') }}</span>
                                        </a>
                                    </div>
                                </div>
                                <div id="recourses-part" class="content" role="tabpanel"
                                    aria-labelledby="recourses-part-trigger">
                                    <h5>{{ __('Recourses') }}</h5>
                                    <div class="step-navigation">
                                        <a class="btn btn-matla btn-next-step" data-step="2" onclick="stepper.next();">
                                            <span>{{ __('Next') }}</span>
                                        </a>
                                        <a class="btn btn-matla btn-next-step" data-step="2"
                                            onclick="stepper.previous();">
                                            <span>{{ __('Previous') }}</span>
                                        </a>
                                    </div>
                                </div>
                                <div id="attachments-part" class="content" role="tabpanel"
                                    aria-labelledby="attachments-part-trigger">
                                    <h5>{{ __('Attachments') }}</h5>
                                    <div class="step-navigation">
                                        <a class="btn btn-matla btn-next-step" data-step="3"
                                            onclick="stepper.previous();">
                                            <span>{{ __('Previous') }}</span>
                                        </a>
                                        <button type="submit" class="btn btn-matla btn-news-save">
                                            {{ __('Save') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
