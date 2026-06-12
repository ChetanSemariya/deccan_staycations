<?php

namespace App\Services;

use App\Models\User;

class DriverLoginService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    
    public function getDriverLoginIssue(User $user): array
    {
        $issues = [];

        if (!$user->personalInformation) {
            $issues[] = 'Personal information is incomplete';
        }

        if ($user->account_type === 'Business Account' && !$user->businessInformation) {
            $issues[] = 'Business information is incomplete';
        }

        if (!$user->vehicleDetails) {
            $issues[] = 'Vehicle details are incomplete';
        }

        if (is_null($user->operating_area)) {
            $issues[] = 'Operating area is incomplete';
        }

        // All data filled, now check approval statuses
        if (empty($issues)) {
            if ($user->personalInformation->status == 0) {
                $issues[] = 'Personal information is not approved by the admin';
            }

            if ($user->account_type === 'Business Account' && $user->businessInformation->status == 0) {
                $issues[] = 'Business information is not approved by the admin';
            }

            if ($user->vehicleDetails->status == 0) {
                $issues[] = 'Vehicle details are not approved by the admin';
            }
        }

        return $issues;
    }
}
