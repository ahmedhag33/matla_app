 <div id="content-and-details-part" class="content active" role="tabpanel"
     aria-labelledby="content-and-details-part-trigger">
     <div class="content-details-wrapper">
         <input type="hidden" name="id" value="">
         <input type="hidden" name="table" value="{{ $table }}">
         <div class="form-group">
             <label class="field-label">
                 {{ __('Program') }} <span class="required">*</span>
             </label>

             <div class="select-wrapper">
                 <select name="task_id" id="task_id" class="task-select" required>
                     <option value="">{{ __('Task') }}</option>
                     @foreach ($tasks as $task)
                         <option value="{{ $task->id }}">{{ $task->title }}</option>
                     @endforeach
                 </select>
                 <span class="field-icon"><i class="icon-arrow-down"></i></span>
                 <span class="text-danger" data-error="task_id"></span>
             </div>
         </div>
         <div class="form-group">
             <label class="details-label">
                 {{ __('News Title') }} <span class="required">*</span>
             </label>

             <input type="text" name="title" class="details-input" placeholder="{{ __('Enter News Title') }}">
             <span class="error text-danger" data-error-for="title"></span>
         </div>

         <!-- تفاصيل الخبر -->
         <div class="form-group">
             <label class="details-label">
                 {{ __('News Summary') }} <span class="required">*</span>
             </label>

             <div class="form-group">
                 <textarea id="summary" name="summary" placeholder="{{ __('Enter News Summary') }}" class="form-control"></textarea>
                 <span class="error text-danger" data-error-for="summary"></span>
             </div>
         </div>
         <div class="form-group">
             <label class="details-label">
                 {{ __('News Content') }} <span class="required">*</span>
             </label>

             <div class="form-group">
                 <textarea id="content" name="content" placeholder="{{ __('Enter News Content') }}" class="form-control"></textarea>
                 <span class="error text-danger" data-error-for="content"></span>
             </div>
         </div>
         <div class="form-group col-lg-6" id="image-dropzone">
             <span class="btn btn-matla-file col new-fileinput-button">
                 <i class="fas fa-plus"></i>
                 <span>{{ __('Add Photo News') }}</span>
             </span>
         </div>
         <div class="table table-striped files" id="image-path-preview">
             <div id="image-path-template" class="row mt-2">
                 <div class="col-auto">
                     <span class="preview" id="preview-image"><img src="data:," alt=""
                             data-dz-thumbnail /></span>
                 </div>
                 <input type="hidden" name="image_path" class="image-path" />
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
                         <a data-dz-remove class="btn btn-matla delete-image-path">
                             <i class="fas fa-trash"></i>
                         </a>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     <div class="step-navigation">
         <a class="btn btn-matla btn-next-step" data-step="1">
             <span>{{ __('Next') }}</span>
         </a>
     </div>
 </div>
