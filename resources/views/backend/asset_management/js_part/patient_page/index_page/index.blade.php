 {{-- Patient Route Core --}}
 <script>
     window.patientRoutes = {
         index: "{{ route('patients.index') }}",
         emergency: "{{ route('patients.emergency') }}",
         summarySearch: "{{ route('patients.summary.search') }}",
         summaryAnimation: "{{ url('patients/summary/animation') }}",
         documentSearch: "{{ route('patients.document.search') }}",
         documentContents: "{{ route('patients.document.contents', ':id') }}",
         cancerPhotoContents: "{{ route('patients.cancer.photo.contents', ':id') }}",
         photoSearch: "{{ route('patients.photo.search') }}",
         lostDataSave: "{{ route('patients.drafts.save') }}",
         lostDataPending: "{{ route('patients.drafts.pending') }}",
         lostDataShow: "{{ route('patients.drafts.show', '__ID__') }}",
         lostDataDelete: "{{ route('patients.drafts.destroy', '__ID__') }}"
     };

     // Required by patient summary search
     window.patientSummarySearchUrl = window.patientRoutes.summarySearch;
 </script>

 <script src="{{ asset('js/custom_backend/patient_management/zoom.js') }}"></script>
 <script src="{{ asset('js/custom_backend/patient_management/patient_filter_age.js') }}"></script>
 <script src="{{ asset('js/custom_backend/patient_management/patient_ajax_file.js') }}"></script>
 <script src="{{ asset('js/custom_backend/patient_management/patient_ajax_filter.js') }}"></script>
 <script src="{{ asset('js/custom_backend/patient_management/patient_ajax_tb_search.js') }}"></script>
 <script src="{{ asset('js/custom_backend/patient_management/patient_ajax_tb_highlight.js') }}"></script>
 <script src="{{ asset('js/custom_backend/patient_management/patient_shared_filter.js') }}"></script>
 <script src="{{ asset('js/custom_backend/patient_management/patient_select_all.js') }}"></script>
 <script src="{{ asset('js/custom_backend/patient_management/patient_import_file.js') }}"></script>
 <script src="{{ asset('js/custom_backend/patient_management/patient_export_excel_file.js') }}"></script>
 <script src="{{ asset('js/custom_backend/patient_management/patient_export_pdf_file.js') }}"></script>
 <script src="{{ asset('js/custom_backend/patient_management/patient_progress_percent.js') }}"></script>


 {{-- Start of Patient Lost Notification --}}
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_notif/patient_lost_data_notification_core.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_notif/patient_lost_data_notification_display.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_notif/patient_lost_data_notification_check.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_notif/patient_lost_data_notification_actions.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_notif/patient_lost_data_notification_init.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_notif/patient_lost_data_notification_start.js') }}">
 </script>
 {{-- End of Patient Lost Notification --}}

 {{-- Start of Patient Recover Data --}}
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_data/patient_recover/patient_recover_data_ckeditor.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_data/patient_recover/patient_recover_data_form.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_data/patient_recover/patient_recover_data_step.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_data/patient_recover/patient_recover_data_success.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_data/patient_recover/patient_recover_data_request.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_data/patient_recover/patient_recover_data_init.js') }}">
 </script>
 {{-- End of Patient Recover Data --}}

 {{-- Start of Patient Temporary Save --}}
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_data/patient_save/patient_temporary_save_init.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_data/patient_save/patient_temporary_save_request.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_data/patient_save/patient_temporary_save_collect.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_data/patient_save/patient_temporary_save_storage.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_lost_data/patient_save/patient_temporary_save_cleanup.js') }}">
 </script>
 {{-- End of Patient Temporary Save --}}

 {{-- Patient Emergency Core --}}
 <script src="{{ asset('js/custom_backend/patient_management/emergency_patient/patient_emergency_ajax.js') }}"></script>
 <script src="{{ asset('js/custom_backend/patient_management/emergency_patient/patient_emergency_form.js') }}"></script>
 <script src="{{ asset('js/custom_backend/patient_management/emergency_patient/patient_emergency_validator.js') }}">
 </script>
 <script src="{{ asset('js/custom_backend/patient_management/emergency_patient/patient_emergency_success.js') }}">
 </script>
 <script src="{{ asset('js/custom_backend/patient_management/emergency_patient/patient_submit_animation.js') }}">
 </script>
 <script src="{{ asset('js/custom_backend/patient_management/emergency_patient/patient_emergency.js') }}"></script>

 {{-- Patient Summary Core --}}
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_core/patient_summary.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_core/patient_summary_state.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_core/patient_summary_search.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_core/patient_summary_result.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_core/patient_summary_preview.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_core/patient_chat_validator.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_core/patient_photo_search.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_core/patient_document_search.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_core/patient_document_content.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_core/patient_cancer_content.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_core/patient_summary_close_action.js') }}">
 </script>

 {{-- Patient Summary Detail Core --}}
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_detail/patient_summary_detail.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_detail/patient_summary_modal.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_detail/patient_summary_info.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_detail/patient_summary_profile.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_detail/patient_summary_refer_doc.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_detail/patient_summary_treatment.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_detail/patient_summary_investigation.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_detail/patient_summary_cancer.js') }}">
 </script>

 {{-- Patient Summary Helpers --}}
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_helper/patient_summary_chat.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_helper/patient_summary_helper.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_helper/patient_summary_typing.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_helper/patient_summary_scroll.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_helper/patient_summary_date_info.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_summary_helper/patient_summary_date_validator.js') }}">
 </script>

 {{-- Patient AI Animation :: Photo --}}
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/photo_section/patient_photo_init.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/photo_section/patient_photo_template.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/photo_section/patient_photo_render.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/photo_section/patient_photo_animation.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/photo_section/patient_photo_effect.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/photo_section/patient_photo_public.js') }}">
 </script>

 {{-- Patient AI Animation :: Information --}}
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/information_section/patient_information_init.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/information_section/patient_information_template.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/information_section/patient_information_render.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/information_section/patient_information_animation.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/information_section/patient_information_effect.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/information_section/patient_information_public.js') }}">
 </script>
 {{-- Patient AI Animation :: Referred Documents --}}

 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/document_section/patient_document_init.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/document_section/patient_document_render.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/document_section/patient_document_animate.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/document_section/patient_document_effect.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/document_section/patient_document_events.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/document_section/patient_document_public.js') }}">
 </script>

 {{-- Patient AI Animation :: Cancer --}}
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/cancer_section/patient_cancer_init.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/cancer_section/patient_cancer_render.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/cancer_section/patient_cancer_template.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/cancer_section/patient_cancer_animation.js') }}">
 </script>
 <script
     src="{{ asset('js/custom_backend/patient_management/index_page/patient_summary/patient_animation/cancer_section/patient_cancer_effect.js') }}">
 </script>
