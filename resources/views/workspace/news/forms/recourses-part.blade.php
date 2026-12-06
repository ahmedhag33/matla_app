   <div id="recourses-part" class="content" role="tabpanel" aria-labelledby="recourses-part-trigger">
       <div class="col-auto d-flex align-items-center">
           <div class="btn-group">
               <a class="btn btn-matla add-source">
                   <i class="fas fa-plus"></i>
               </a>
               <a data-dz-remove class="btn btn-matla delete-source">
                   <i class="fas fa-trash"></i>
               </a>
           </div>
       </div>
       <br>
       <table class="table" data-repeater-list="0">
           <tbody>
               <tr>
                   <th scope="row">{{ __('Source') }} <span class="text-danger">*</span></th>
                   <td>
                       <div class="form-group">
                           <input type="text" name="sources[0][title]" class="details-input"
                               placeholder="{{ __('Enter News Source') }}">
                       </div>
                   </td>
               </tr>
               <tr>
                   <th scope="row">{{ __('Description') }}</th>
                   <td>
                       <div class="form-group">
                           <textarea id="summary" name="sources[0][description]" placeholder="{{ __('Enter Description Source') }}"
                               class="form-control"></textarea>
                       </div>
                   </td>
               </tr>
               <tr>
                   <th scope="row">{{ __('Url') }}</th>
                   <td>
                       <div class="form-group">
                           <input type="url" name="sources[0][url]" class="details-input">
                       </div>
                   </td>
               </tr>
           </tbody>
       </table>
       <div class="step-navigation">
           <a class="btn btn-matla btn-next-step" data-step="2" onclick="stepper.next();">
               <span>{{ __('Next') }}</span>
           </a>
           <a class="btn btn-matla btn-next-step" data-step="2" onclick="stepper.previous();">
               <span>{{ __('Previous') }}</span>
           </a>
       </div>
   </div>
