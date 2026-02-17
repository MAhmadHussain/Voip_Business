<?php

namespace App\Containers\AppSection\User\Models;

use App\Ship\Parents\Models\Model as ParentModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class CompanyProfile extends ParentModel
{
    protected $table = 'company_profiles';

    protected $fillable = [
        'user_id',
        'company_name',
        'registration_number',
        'tax_id',
        'country',
        'contact_person',
        'contact_phone',
        'contact_email',
        'estimated_monthly_minutes',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
