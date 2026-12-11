<x-mail::message>
# New website inquiry

**Name:** {{ $inquiry->name }}<br>
**Email:** {{ $inquiry->email }}<br>
@if ($inquiry->phone)
**Phone:** {{ $inquiry->phone }}<br>
@endif
**Subject:** {{ $inquiry->subject }}

<x-mail::panel>
{{ $inquiry->message }}
</x-mail::panel>

Reply to this email to answer {{ $inquiry->name }} directly.

<x-mail::button :url="url(config('marby.admin_path'))">
Open admin dashboard
</x-mail::button>

Sent from the {{ config('app.name') }} website on {{ $inquiry->created_at->timezone(config('marby.timezone'))->format('M j, Y g:i A') }}
</x-mail::message>
