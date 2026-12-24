 @if (session('success'))
     <div class="language-success-message">
         <i class="fas fa-check-circle"></i>
         <span>{{ session('success') }}</span>
     </div>
 @endif

 @if ($errors->any())
     <div class="language-error-message">
         <i class="fas fa-exclamation-circle"></i>

         <div>
             @foreach ($errors->all() as $error)
                 <p>{{ $error }}</p>
             @endforeach
         </div>
     </div>
 @endif
