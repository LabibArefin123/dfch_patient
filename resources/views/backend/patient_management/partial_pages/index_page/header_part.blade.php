 <div class="d-flex justify-content-between align-items-center">
     <h1 class="m-0">Patients Records</h1>

     <div class="d-flex gap-2">
         <a href="{{ route('patients.create') }}" class="btn btn-success btn-sm">
             <i class="fas fa-user-plus mr-1"></i>
             New Patient
         </a>

         <button type="button" class="btn btn-primary btn-sm" id="openPatientSummaryModal" data-toggle="modal"
             data-target="#patientSummaryModal">
             <i class="fas fa-notes-medical mr-1"></i>
             Patient Overview
         </button>

         <button id="delete-selected" class="btn btn-danger btn-sm d-none">
             <i class="fas fa-trash-alt mr-1"></i>
             Delete Selected
         </button>

         <button class="export-excel d-none" href="{{ route('patients.export.excel') }}">
             <i class="fas fa-file-excel text-success mr-1"></i>
             Export to Excel
         </button>

         <button class="export-pdf d-none" href="{{ route('patients.export.pdf') }}">
             <i class="fas fa-file-pdf text-danger mr-1"></i>
             Export to PDF
         </button>

         <div class="dropdown">
             <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-toggle="dropdown"
                 aria-haspopup="true" aria-expanded="false">
                 <i class="fas fa-ellipsis-h mr-1"></i>
                 More
             </button>

             <div class="dropdown-menu dropdown-menu-right">
                 <a class="dropdown-item import-excel" href="{{ route('patients.import.excel') }}">
                     <i class="fas fa-file-import mr-2 text-success"></i>
                     Import from Excel
                 </a>

                 <a class="dropdown-item import-word" href="{{ route('patients.import.word') }}">
                     <i class="fas fa-file-word mr-2 text-primary"></i>
                     Import from Word
                 </a>

                 <div class="dropdown-divider"></div>

                 <a href="{{ route('patients.card.list.index') }}" class="dropdown-item">
                     <i class="fas fa-id-card mr-2 text-primary"></i>
                     Patient Cards
                 </a>

                 <a href="#" class="dropdown-item" data-toggle="modal" data-target="#patientEmergencyModal">
                     <i class="fas fa-ambulance mr-2 text-danger"></i>
                     Emergency Patients
                 </a>
             </div>
         </div>
     </div>
 </div>
