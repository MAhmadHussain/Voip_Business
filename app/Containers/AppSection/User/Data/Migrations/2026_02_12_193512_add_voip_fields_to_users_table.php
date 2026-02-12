<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('account_type', ['individual', 'company'])
                ->after('password');

            $table->enum('status', [
                'pending_email',
                'onboarding_incomplete',
                'under_review',
                'active',
                'rejected',
                'suspended'
            ])->default('pending_email');

            $table->enum('kyc_status', [
                'not_submitted',
                'pending_review',
                'approved',
                'rejected'
            ])->default('not_submitted');

            $table->integer('risk_score')->default(0);
            $table->enum('risk_level', ['low', 'medium', 'high', 'critical'])
                ->default('low');

            $table->string('signup_ip')->nullable();
            $table->string('signup_ip_country', 2)->nullable();

        });

    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'account_type',
                'status',
                'kyc_status',
                'risk_score',
                'risk_level',
                'signup_ip',
                'signup_ip_country'
            ]);

        });
    }
};
