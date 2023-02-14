@component('mail::message')
# Hello {{ $send->deanname }}

New Application for {{$send->name}} received from the Department of {{$send->dept}}

Thanks,<br>
{{ $send->sender }}.
@endcomponent
