 <div class="col-lg-5 mb-3">
     <div class="org-show-card h-100">
         <div class="org-show-card-header">
             <div class="org-show-card-icon contact">
                 <i class="fas fa-address-book"></i>
             </div>

             <div>
                 <h5>Contact Information</h5>
                 <p>Organization phone and contact numbers.</p>
             </div>
         </div>

         <div class="org-show-card-body">
             <div class="org-contact-list">
                 {{-- Mobile Phone 1 --}}
                 <div class="org-contact-item">
                     <div class="org-contact-icon">
                         <i class="fas fa-mobile-alt"></i>
                     </div>

                     <div class="org-contact-info">
                         <span>Mobile Phone 1</span>
                         <strong>{{ $organization->phone_1 ?: 'Not provided' }}</strong>
                     </div>
                 </div>

                 {{-- Mobile Phone 2 --}}
                 <div class="org-contact-item">
                     <div class="org-contact-icon">
                         <i class="fas fa-mobile-alt"></i>
                     </div>

                     <div class="org-contact-info">
                         <span>Mobile Phone 2</span>
                         <strong>{{ $organization->phone_2 ?: 'Not provided' }}</strong>
                     </div>
                 </div>

                 {{-- Land Phone 1 --}}
                 <div class="org-contact-item">
                     <div class="org-contact-icon landline">
                         <i class="fas fa-phone"></i>
                     </div>

                     <div class="org-contact-info">
                         <span>Land Phone 1</span>
                         <strong>{{ $organization->land_phone_1 ?: 'Not provided' }}</strong>
                     </div>
                 </div>

                 {{-- Land Phone 2 --}}
                 <div class="org-contact-item">
                     <div class="org-contact-icon landline">
                         <i class="fas fa-phone"></i>
                     </div>

                     <div class="org-contact-info">
                         <span>Land Phone 2</span>
                         <strong>{{ $organization->land_phone_2 ?: 'Not provided' }}</strong>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>
