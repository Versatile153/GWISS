@component('mail::message')
# Welcome to GWISS, {{ $staffName }}

Your staff portal account has been created. Use the credentials below to sign in.

@component('mail::panel')
**Email:** {{ $user->email }}  
**Password:** `{{ $plainPassword }}`
@endcomponent

For security, please **change your password** immediately after your first login.

@component('mail::button', ['url' => $loginUrl, 'color' => 'primary'])
Sign In to GWISS Portal
@endcomponent

If you didn't expect this email, please contact the school ICT office immediately.

Warm regards,  
**God's Wisdom International Secondary School**  
Ozubulu, Anambra State
@endcomponent