 <div class="org-show-header">
     <div class="org-show-heading">
         <div class="org-show-heading-icon">
             <i class="fas fa-building"></i>
         </div>

         <div>
             <h3>Organization Details</h3>
             <p>View organization profile, contact information and branding.</p>
         </div>
     </div>

     <div class="org-show-header-actions">
         <a href="{{ route('organizations.index') }}" class="org-show-back-btn">
             <i class="fas fa-arrow-left"></i>
             Back to Organizations
         </a>

         <a href="{{ route('organizations.edit', $organization->id) }}" class="org-show-edit-btn">
             <i class="fas fa-edit"></i>
             Edit Organization
         </a>
     </div>
 </div>
