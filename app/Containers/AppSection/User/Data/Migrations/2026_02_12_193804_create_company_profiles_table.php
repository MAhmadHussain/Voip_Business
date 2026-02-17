<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('company_name');
            $table->string('registration_number')->nullable();
            $table->string('tax_id')->nullable();
            $table->string('country', 2);

            $table->string('contact_person');
            $table->string('contact_phone');
            $table->string('contact_email')->nullable();

            $table->integer('estimated_monthly_minutes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};
