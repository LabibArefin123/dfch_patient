 <td class="patient-info-td">
     @if (isset($report->patient))
         <div class="patient-info-card">

             {{-- Patient Avatar --}}
             <div class="patient-info-avatar">
                 <i class="fas fa-user-injured"></i>
             </div>

             {{-- Patient Details --}}
             <div class="patient-info-content">

                 {{-- Patient Name --}}
                 <div class="patient-info-name">
                     {{ $report->patient->patient_name }}
                 </div>

                 {{-- Patient Code --}}
                 @if (!empty($report->patient->patient_code))
                     <div class="patient-info-code">
                         <i class="fas fa-id-card"></i>
                         <span>
                             {{ $report->patient->patient_code }}
                         </span>
                     </div>
                 @endif

                 {{-- Patient Age --}}
                 @if (isset($report->patient->age))
                     <div class="patient-info-age">
                         <i class="fas fa-birthday-cake"></i>

                         <span>
                             {{ $report->patient->age }}

                             @if ($report->patient->age == 1)
                                 year old
                             @else
                                 years old
                             @endif
                         </span>
                     </div>
                 @endif

                 @if (
                     !empty($report->patient->phone_1) ||
                         !empty($report->patient->phone_2) ||
                         !empty($report->patient->phone_f_1) ||
                         !empty($report->patient->phone_m_1))
                     <div class="patient-info-phones">

                         {{-- Primary Phone --}}
                         @if (!empty($report->patient->phone_1))
                             <div class="patient-phone-item primary">
                                 <i class="fas fa-phone"></i>

                                 <span>
                                     {{ $report->patient->phone_1 }}
                                 </span>

                                 <small>Primary</small>
                             </div>
                         @endif


                         {{-- Secondary Phone --}}
                         @if (!empty($report->patient->phone_2))
                             <div class="patient-phone-item">
                                 <i class="fas fa-phone-alt"></i>

                                 <span>
                                     {{ $report->patient->phone_2 }}
                                 </span>

                                 <small>Secondary</small>
                             </div>
                         @endif


                         {{-- Father's Phone --}}
                         @if (!empty($report->patient->phone_f_1))
                             <div class="patient-phone-item">
                                 <i class="fas fa-male"></i>

                                 <span>
                                     {{ $report->patient->phone_f_1 }}
                                 </span>

                                 <small>Father</small>
                             </div>
                         @endif


                         {{-- Mother's Phone --}}
                         @if (!empty($report->patient->phone_m_1))
                             <div class="patient-phone-item">
                                 <i class="fas fa-female"></i>

                                 <span>
                                     {{ $report->patient->phone_m_1 }}
                                 </span>

                                 <small>Mother</small>
                             </div>
                         @endif

                     </div>
                 @endif

             </div>

         </div>
     @else
         <div class="patient-info-empty">
             <i class="fas fa-user-slash"></i>
             <span>Patient information unavailable</span>
         </div>
     @endif

 </td>
