<x-mail::message>
# New enquiry

**{{ $enquiry->name }}** wrote about {{ $enquiry->service ?: 'a photography booking' }}.

**Email:** {{ $enquiry->email }}

**Phone:** {{ $enquiry->phone }}

**Event date:** {{ optional($enquiry->event_date)->toFormattedDateString() ?: 'Not specified' }}

**Location:** {{ $enquiry->event_location ?: 'Not specified' }}

**Budget:** {{ $enquiry->budget ?: 'Not specified' }}

{{ $enquiry->message }}

<x-mail::button :url="route('admin.enquiries.show', $enquiry)">
Open the enquiry
</x-mail::button>
</x-mail::message>
