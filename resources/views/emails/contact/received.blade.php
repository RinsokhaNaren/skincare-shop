@component('mail::message')
# New Contact Message 📩

**From:** {{ $name }} ({{ $email }})
**Subject:** {{ $contactSubject }}

@component('mail::panel')
{{ $messageBody }}
@endcomponent

You can reply directly to this email to respond to {{ $name }}.

Thanks,
**{{ config('app.name') }}**
@endcomponent
