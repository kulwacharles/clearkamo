<?php

namespace App\Support;

use App\Models\SiteContent;

/** Visitor form error messages from the admin menu screens. */
trait FormMessages
{
    protected function messages(): array
    {
        return [
            'required' => SiteContent::text('msg_required'),
            'email' => SiteContent::text('msg_email'),
            'min' => SiteContent::text('msg_min'),
            'max' => SiteContent::text('msg_max'),
            'in' => SiteContent::text('msg_choice'),
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'full_name' => SiteContent::text('name_full_name'), 'userName' => SiteContent::text('name_full_name'),
            'email' => SiteContent::text('name_email'), 'userEmail' => SiteContent::text('name_email'),
            'phone' => SiteContent::text('name_phone'), 'company_name' => SiteContent::text('name_company_name'),
            'focus' => SiteContent::text('name_focus'), 'timeframe' => SiteContent::text('name_timeframe'),
            'details' => SiteContent::text('name_details'), 'business_summary' => SiteContent::text('name_details'),
            'newMessage' => SiteContent::text('name_message'),
        ];
    }
}
