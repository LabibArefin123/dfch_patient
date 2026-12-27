 <div class="col-lg-7 mb-3">
     <div class="org-show-card h-100">
         <div class="org-show-card-header">
             <div class="org-show-card-icon">
                 <i class="fas fa-info-circle"></i>
             </div>

             <div>
                 <h5>Basic Information</h5>
                 <p>Organization identity and general information.</p>
             </div>
         </div>

         <div class="org-show-card-body">
             <div class="org-detail-grid">
                 {{-- Organization Name --}}
                 <div class="org-detail-item">
                     <span class="org-detail-label">
                         <i class="fas fa-building"></i>
                         Organization Name
                     </span>

                     <strong>{{ $organization->name ?: 'Not provided' }}</strong>
                 </div>

                 {{-- Short Name --}}
                 <div class="org-detail-item">
                     <span class="org-detail-label">
                         <i class="fas fa-signature"></i>
                         Organization Short Name
                     </span>

                     <strong>
                         {{ $organization->organization_logo_name ?: 'Not provided' }}
                     </strong>
                 </div>

                 {{-- Slogan --}}
                 <div class="org-detail-item">
                     <span class="org-detail-label">
                         <i class="fas fa-quote-left"></i>
                         Organization Slogan
                     </span>

                     <strong>
                         {{ $organization->organization_slogan ?: 'Not provided' }}
                     </strong>
                 </div>

                 {{-- Location --}}
                 <div class="org-detail-item">
                     <span class="org-detail-label">
                         <i class="fas fa-map-marker-alt"></i>
                         Organization Location
                     </span>

                     <strong>
                         {{ $organization->organization_location ?: 'Not provided' }}
                     </strong>
                 </div>
             </div>
         </div>
     </div>
 </div>
