 <div id="content-and-details-part" class="content active" role="tabpanel"
     aria-labelledby="content-and-details-part-trigger">
     <div class="content-details-wrapper">

         <div class="form-group">
             <label class="details-label">
                 {{ __('News Title') }} <span class="required">*</span>
             </label>

             <input type="text" name="title" class="details-input" placeholder="{{ __('Enter News Title') }}">
         </div>

         <!-- تفاصيل الخبر -->
         <div class="form-group">
             <label class="details-label">
                 {{ __('News Summary') }} <span class="required">*</span>
             </label>

             <div class="form-group">
                 <textarea id="summary" name="summary" placeholder="{{ __('Enter News Summary') }}" class="form-control"></textarea>
             </div>
         </div>
         <div class="form-group">
             <label class="details-label">
                 {{ __('News Content') }} <span class="required">*</span>
             </label>

             <div class="form-group">
                 <textarea id="content" name="content" placeholder="{{ __('Enter News Content') }}" class="form-control"></textarea>
             </div>
         </div>
     </div>
     <div class="step-navigation">
         <a class="btn btn-matla btn-next-step" data-step="1" onclick="stepper.next();">
             <span>{{ __('Next') }}</span>
         </a>
     </div>
 </div>
