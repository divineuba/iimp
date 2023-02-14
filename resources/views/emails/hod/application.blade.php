@component('mail::message')
# Hello {{ $send->hodname }}

New Application for {{$send->name}} received

Thanks,<br>
{{ $send->sender }}.
@endcomponent
