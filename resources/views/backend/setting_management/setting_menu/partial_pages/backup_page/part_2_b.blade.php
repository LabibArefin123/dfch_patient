 <div class="backup-generation-card">
     <div class="backup-generation-top">
         <div class="backup-generation-icon">
             <i class="fas fa-database"></i>
         </div>

         <span class="backup-ready-status">
             <span></span>
             Ready to Export
         </span>
     </div>

     <h5>Full Database Export</h5>

     <p class="backup-generation-description">
         Generate a complete SQL backup of your application's
         database. The generated file can be downloaded and
         stored securely for future recovery.
     </p>

     <div class="backup-file-preview">
         <div class="backup-file-icon">
             <i class="fas fa-file-code"></i>
         </div>

         <div class="backup-file-information">
             <strong>Database Backup File</strong>
             <span>SQL Database Export (.sql)</span>
         </div>

         <span class="backup-file-extension">.SQL</span>

     </div>

     <div class="backup-generation-divider"></div>

     <form action="{{ route('settings.database.backup.download') }}" method="POST" class="backup-download-form">
         @csrf
         <button type="submit" class="backup-download-btn">
             <i class="fas fa-download"></i>
             <span>Generate & Download Backup</span>
             <i class="fas fa-arrow-right backup-button-arrow"></i>
         </button>
     </form>

     <div class="backup-generation-note">
         <i class="fas fa-info-circle"></i>
         Your backup will be generated when you submit this request.
     </div>
 </div>
