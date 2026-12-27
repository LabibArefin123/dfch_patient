 <div class="meeting-today-pagination">
     <div class="meeting-pagination-info">
         Showing
         <strong>{{ $patientMeetings->firstItem() ?? 0 }}</strong>
         to
         <strong>{{ $patientMeetings->lastItem() ?? 0 }}</strong>
         of
         <strong>{{ $patientMeetings->total() }}</strong>
         meetings
     </div>

     <div>
         {{ $patientMeetings->appends(request()->query())->links('pagination::bootstrap-5') }}
     </div>
 </div>
