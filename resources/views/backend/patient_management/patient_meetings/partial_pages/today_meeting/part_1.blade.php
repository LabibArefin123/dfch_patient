 <div class="meeting-today-card-header">
     <div class="meeting-today-card-title">
         <div class="meeting-title-icon">
             <i class="fas fa-users"></i>
         </div>

         <div>
             <h5>Patient Meeting List</h5>
             <span>Today's scheduled appointments</span>
         </div>
     </div>

     <div class="meeting-today-count">
         <i class="fas fa-list-ul"></i>
         {{ $patientMeetings->total() }} Meetings
     </div>
 </div>
