@extends('layouts.admin')
@section('title', 'Enquiries')
@section('content')
    <div class="mb-6 flex flex-wrap justify-between gap-3">
        <form class="flex gap-2" method="GET">
            <input name="q" value="{{ request('q') }}" class="admin-input" placeholder="Search name, email, phone">
            <select name="status" class="admin-select">
                <option value="">All statuses</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn btn-line-dark" type="submit">Filter</button>
        </form>
        <a href="{{ route('admin.enquiries.export') }}" class="btn btn-line-dark">Export CSV</a>
    </div>
    <div class="overflow-x-auto border border-beige bg-white">
        <table class="w-full text-left text-sm">
            <thead class="text-[0.68rem] uppercase tracking-[0.14em] text-muted"><tr><th class="px-4 py-3">Name</th><th>Service</th><th>Status</th><th>Received</th></tr></thead>
            <tbody>
                @foreach ($enquiries as $enquiry)
                    <tr class="border-t border-beige">
                        <td class="px-4 py-3"><a href="{{ route('admin.enquiries.show', $enquiry) }}">{{ $enquiry->name }}</a><p class="text-muted">{{ $enquiry->email }}</p></td>
                        <td>{{ $enquiry->service }}</td>
                        <td>{{ $enquiry->statusLabel() }}</td>
                        <td>{{ $enquiry->created_at->format('d M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $enquiries->links() }}</div>
@endsection
