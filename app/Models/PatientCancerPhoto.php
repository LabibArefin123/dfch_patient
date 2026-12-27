<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientCancerPhoto extends Model
{
    protected $fillable = [
        'patient_id',
        'total_cancer',
        'cancer_remarks',
    ];

    protected $casts = [
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function cancers()
    {
        return $this->hasMany(PatientCancer::class);
    }
}
