 <div class="maintenance-hero-content">
     <div class="maintenance-hero-eyebrow">
         <span class="maintenance-status-pulse"></span>
         WEBSITE AVAILABILITY
     </div>

     <h2>
         {{ $maintenanceEnabled ? 'Maintenance Mode Is Active' : 'Your Website Is Live' }}
     </h2>

     <p>
         {{ $maintenanceEnabled
             ? 'Your website is currently in maintenance mode. Visitors may see the maintenance announcement while updates are being performed.'
             : 'Your website is currently accessible. You can activate maintenance mode whenever you need to perform updates or system operations.' }}
     </p>

     <div class="maintenance-hero-meta">
         <span>
             <i class="fas fa-globe"></i>
             Website Status
         </span>

         <span class="maintenance-hero-status">
             {{ $maintenanceEnabled ? 'Under Maintenance' : 'Publicly Accessible' }}
         </span>
     </div>
 </div>
