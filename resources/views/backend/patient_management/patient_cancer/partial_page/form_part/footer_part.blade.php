 <div class="cancer-form-footer">

     <div class="cancer-footer-note">
         <i class="fas fa-lock"></i>
         Patient medical information is handled securely.
     </div>

     <div class="cancer-footer-actions">

         <button type="reset" class="cancer-reset-btn">
             <i class="fas fa-redo"></i>
             Reset
         </button>

         <button type="submit" class="cancer-submit-btn">
             <i class="fas fa-save"></i>

             {{ $isEdit ? 'Update Report' : 'Save Report' }}
         </button>
     </div>
 </div>
