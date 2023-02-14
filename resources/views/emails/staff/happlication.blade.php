@component('mail::message')
# Hello {{ $send->name }}

Congratulations!!!
Your application for the Position <strong>{{$send->posti}}</strong> has been approved by the {{$send->commitee}} commitee
and sent to the {{$send->ncommitee}} for review

Thanks,<br>
{{ $send->sender }}.
@endcomponent
