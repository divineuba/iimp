@component('mail::message')
# Hello {{ $send->hodname }}

Application of {{$send->name}} for the Position <strong>{{$send->posti}}</strong> has been rejected by the {{$send->commitee}} commitee
<br>

Reason: <strong>{{$send->reason}}</strong>

Thanks,<br>
{{ $send->sender }}.
@endcomponent
