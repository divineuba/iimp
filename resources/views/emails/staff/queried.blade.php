@component('mail::message')
# Hello {{ $send->name }}

Your application for the Position <strong>{{$send->posti}}</strong> has been queried by the {{$send->commitee}} commitee

<br>

Reason: <strong>{{$send->reason}}</strong>

<br>
Please Login, Update and Submit

Thanks,<br>
{{ $send->sender }}.
@endcomponent
