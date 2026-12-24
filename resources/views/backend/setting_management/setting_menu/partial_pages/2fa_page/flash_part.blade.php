   @if (session('success'))
       <div class="twofa-alert twofa-alert-success">
           <i class="fas fa-check-circle"></i>
           <span>{{ session('success') }}</span>
       </div>
   @endif

   @if (session('error'))
       <div class="twofa-alert twofa-alert-danger">
           <i class="fas fa-exclamation-circle"></i>
           <span>{{ session('error') }}</span>
       </div>
   @endif

   @if ($errors->any())
       <div class="twofa-alert twofa-alert-danger">
           <i class="fas fa-exclamation-circle"></i>
           <div>
               @foreach ($errors->all() as $error)
                   <div>{{ $error }}</div>
               @endforeach
           </div>
       </div>
   @endif
