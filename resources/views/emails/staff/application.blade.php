@component('mail::message')
# Hello {{ $send->name }}

Your application for the Position <strong>{{$send->posti}}</strong> has been submitted successfully

Thanks,<br>
{{ $send->sender }}.
@endcomponent
