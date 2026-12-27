<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientCancer extends Model
{
    protected $fillable = [
        'patient_cancer_photo_id',
        'cancer_date',
        'xray_photo',
        'xray_description',
    ];

    protected $casts = [
        'cancer_date' => 'date',
        'xray_photo' => 'array',
    ];

    public function patientCancerPhoto()
    {
        return $this->belongsTo(
            PatientCancerPhoto::class,
            'patient_cancer_photo_id'
        );
    }
}
