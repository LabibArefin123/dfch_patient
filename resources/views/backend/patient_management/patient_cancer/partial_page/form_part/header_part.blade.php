 <div class="cancer-page-header">
     <div class="cancer-header-content">
         <div class="cancer-header-icon">
             <i class="fas fa-x-ray"></i>
         </div>

         <div class="cancer-header-text">
             <h1>{{ $isEdit ? 'Edit Patient Cancer Report' : 'Add Patient Cancer Report' }}</h1>
             <p>
                 {{ $isEdit
                     ? 'Update patient cancer information and X-ray findings.'
                     : 'Create a patient report with cancer information and X-ray findings.' }}
             </p>
         </div>
     </div>

     <a href="{{ route('patient-cancer-photos.index') }}" class="cancer-back-btn">
         <i class="fas fa-arrow-left"></i>
         Back to Reports
     </a>
 </div>
