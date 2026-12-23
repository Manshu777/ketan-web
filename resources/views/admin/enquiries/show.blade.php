@extends('layouts.admin')
@section('title', $enquiry->name)
@section('content')
    <div class="grid gap-8 lg:grid-cols-3">
        <article class="space-y-3 border border-beige bg-white p-6 lg:col-span-2">
            <p>{{ $enquiry->email }} · {{ $enquiry->phone }}</p>
            <p>{{ $enquiry->service }} · {{ optional($enquiry->event_date)->toFormattedDateString() }} · {{ $enquiry->event_location }}</p>
            <p>Budget: {{ $enquiry->budget ?: 'Not given' }}</p>
            <p class="leading-7">{{ $enquiry->message }}</p>
            <div class="flex gap-4 text-sm">
                <a href="mailto:{{ $enquiry->email }}">Email</a>
                <a href="{{ $enquiry->whatsappUrl() }}" target="_blank" rel="noopener">WhatsApp</a>
            </div>
        </article>
        <aside class="space-y-4">
            <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="border border-beige bg-white p-5">
                @csrf @method('PUT')
                <label class="block"><span class="admin-label">Status</span>
                    <select name="status" class="admin-select">
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($enquiry->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="btn btn-gold mt-4" type="submit">Update</button>
            </form>
            <form method="POST" action="{{ route('admin.enquiries.notes', $enquiry) }}" class="border border-beige bg-white p-5">
                @csrf
                <label class="block"><span class="admin-label">Internal note</span><textarea name="note" class="admin-textarea" required></textarea></label>
                <button class="btn btn-line-dark mt-4" type="submit">Add note</button>
            </form>
            <div class="space-y-3 text-sm">
                @foreach ($enquiry->notes as $note)
                    <p class="border border-beige bg-white p-3">{{ $note->note }}<span class="mt-2 block text-xs text-muted">{{ $note->author?->name }} · {{ $note->created_at->diffForHumans() }}</span></p>
                @endforeach
            </div>
        </aside>
    </div>
@endsection
