<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_cancers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_cancer_photo_id')->nullable()->index();
            $table->date('cancer_date')->nullable();
            // Multiple X-ray image paths for this individual cancer.
            $table->json('xray_photo')->nullable();
            // Description of this cancer's X-ray findings.
            $table->longText('xray_description')->nullable();
            $table->timestamps();
            $table->index('cancer_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_cancers');
    }
};
