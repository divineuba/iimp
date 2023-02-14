@component('mail::message')
# Hello {{ $send->name }}

Your application for the Position <strong>{{$send->posti}}</strong> has been rejected by the {{$send->commitee}} commitee
<br>

Reason: <strong>{{$send->reason}}</strong>

Thanks,<br>
{{ $send->sender }}.
@endcomponent
