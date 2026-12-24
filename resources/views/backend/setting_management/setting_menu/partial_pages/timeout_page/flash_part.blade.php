 @if (session('success'))
     <div class="timeout-alert timeout-alert-success">
         <div class="timeout-alert-icon">
             <i class="fas fa-check"></i>
         </div>
         <div>
             <strong>Settings Updated</strong>
             <p>{{ session('success') }}</p>
         </div>
         <button type="button" class="timeout-alert-close" data-dismiss="alert" aria-label="Close">
             <i class="fas fa-times"></i>
         </button>
     </div>
 @endif

 @if (session('error'))
     <div class="timeout-alert timeout-alert-error">
         <div class="timeout-alert-icon">
             <i class="fas fa-exclamation-triangle"></i>
         </div>
         <div>
             <strong>Something Went Wrong</strong>
             <p>{{ session('error') }}</p>
         </div>
         <button type="button" class="timeout-alert-close" data-dismiss="alert" aria-label="Close">
             <i class="fas fa-times"></i>
         </button>
     </div>
 @endif

 @if ($errors->any())
     <div class="timeout-alert timeout-alert-error">
         <div class="timeout-alert-icon">
             <i class="fas fa-exclamation-circle"></i>
         </div>
         <div>
             <strong>Please check your selection</strong>
             <ul class="mb-0 mt-1">
                 @foreach ($errors->all() as $error)
                     <li>{{ $error }}</li>
                 @endforeach
             </ul>
         </div>
     </div>
 @endif
