   <div id="recourses-part" class="content" role="tabpanel" aria-labelledby="recourses-part-trigger">
       <div class="col-auto d-flex align-items-center">
           <button type="button" class="btn btn-matla add-source">
               <i class="fas fa-plus"></i>
           </button>
       </div>
       <br>
       <div id="sources-container">
           <div class="source-item">
               <div class="d-flex justify-content-end mb-2">
                   <button type="button" class="btn btn-danger delete-source">
                       <i class="fas fa-trash"></i>
                   </button>
               </div>
               <table class="table source-table">
                   <tbody>
                       <tr>
                           <th scope="row">
                               {{ __('Source') }} <span class="text-danger">*</span>
                           </th>
                           <td>
                               <div class="form-group">
                                   <input type="text" name="sources[0][title]" class="details-input"
                                       placeholder="{{ __('Enter News Source') }}">
                                       <span class="error text-danger" data-error-for="sources[0][title]"></span>
                               </div>
                           </td>
                       </tr>
                       <tr>
                           <th scope="row">{{ __('Description') }}</th>
                           <td>
                               <div class="form-group">
                                   <textarea name="sources[0][description]" placeholder="{{ __('Enter Description Source') }}" class="form-control"></textarea>
                                   <span class="error text-danger" data-error-for="sources[0][description]"></span>
                               </div>
                           </td>
                       </tr>
                       <tr>
                           <th scope="row">{{ __('Url') }}</th>
                           <td>
                               <div class="form-group">
                                   <input type="url" name="sources[0][url]" class="details-input">
                                   <span class="error text-danger" data-error-for="sources[0][url]"></span>
                               </div>
                           </td>
                       </tr>
                   </tbody>
               </table>
           </div>
       </div>
       <div class="step-navigation">
           <a class="btn btn-matla btn-next-step" data-step="2">
               <span>{{ __('Next') }}</span>
           </a>
           <a class="btn btn-matla" data-step="2" onclick="stepper.previous();">
               <span>{{ __('Previous') }}</span>
           </a>
       </div>
   </div>
