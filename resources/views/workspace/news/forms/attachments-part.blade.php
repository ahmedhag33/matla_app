<div id="attachments-part" class="content" role="tabpanel" aria-labelledby="attachments-part-trigger">
    <div class="card-body">
        <div id="actions" class="row">
            <div class="col-lg-6">
                <div class="btn-group w-100">
                    <span class="btn btn-matla-file col fileinput-button">
                        <i class="fas fa-plus"></i>
                        <span>{{ __('Add File') }}</span>
                    </span>
                    <button type="submit" class="btn btn-matla col start">
                        <i class="fas fa-upload"></i>
                        <span>{{ __('Start upload') }}</span>
                    </button>
                    <button type="reset" class="btn btn-matla col cancel">
                        <i class="fas fa-times-circle"></i>
                        <span>{{ __('Cancel upload') }}</span>
                    </button>
                </div>
            </div>
            <div class="col-lg-6 d-flex align-items-center">
                <div class="fileupload-process w-100">
                    <div id="total-progress" class="progress progress-striped active" role="progressbar"
                        aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                        <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="table table-striped files" id="previews">
            <div id="template" class="row mt-2">
                <div class="col-auto">
                    <span class="preview"><img src="data:," alt="" data-dz-thumbnail /></span>
                </div>
                <input type="name" name="news_file" multiple class="file-name" style="display: none;" />
                <div class="col d-flex align-items-center">
                    <p class="mb-0">
                        <span class="lead" data-dz-name></span>
                        (<span data-dz-size></span>)
                    </p>
                    <strong class="error text-danger" data-dz-errormessage></strong>
                </div>
                <div class="col-4 d-flex align-items-center">
                    <div class="progress progress-striped active w-100" role="progressbar" aria-valuemin="0"
                        aria-valuemax="100" aria-valuenow="0">
                        <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>
                    </div>
                </div>
                <div class="col-auto d-flex align-items-center">
                    <div class="btn-group">
                        <a class="btn btn-matla start">
                            <i class="fas fa-upload"></i>
                        </a>
                        <a data-dz-remove class="btn btn-matla delete">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="step-navigation">
        <a class="btn btn-matla btn-next-step" data-step="3" onclick="stepper.previous();">
            <span>{{ __('Previous') }}</span>
        </a>
        <button type="submit" class="btn btn-matla btn-news-save">
            {{ __('Save') }}
        </button>
    </div>
</div>
