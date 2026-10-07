<x-mail::message>
{!! nl2br(e($body)) !!}

<x-mail::subcopy>
Bu e-postayı {{ app(\App\Settings\GeneralSettings::class)->site_name }} üyesi olduğunuz için aldınız.
</x-mail::subcopy>
</x-mail::message>
