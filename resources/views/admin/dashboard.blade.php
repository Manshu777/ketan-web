@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
    @if ($site->usesPlaceholderContact() || $sampleMedia || $sampleTestimonials)
        <div class="mb-8 border border-gold/50 bg-white px-5 py-4 text-sm leading-7">
            <p class="font-medium">Before launch</p>
            @if ($site->usesPlaceholderContact())<p>Contact details are still placeholders. Update them in settings.</p>@endif
            @if ($sampleMedia)<p>{{ $sampleMedia }} sample photographs or films are published. Replace them from Photographs and Videos.</p>@endif
            @if ($sampleTestimonials)<p>{{ $sampleTestimonials }} sample testimonials are in the library. Remove them before the site goes live.</p>@endif
            @if (! $site->statistics())<p>Website statistics stay hidden until you add real figures in settings.</p>@endif
        </div>
    @endif
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach (['categories' => 'Categories', 'photographs' => 'Photographs', 'videos' => 'Videos', 'enquiries' => 'Enquiries', 'new_enquiries' => 'New enquiries', 'featured' => 'Featured photographs'] as $key => $label)
            <article class="border border-beige bg-white p-5">
                <p class="text-[0.68rem] uppercase tracking-[0.16em] text-muted">{{ $label }}</p>
                <p class="mt-3 font-serif text-4xl">{{ $counts[$key] }}</p>
            </article>
        @endforeach
    </div>
    <div class="mt-8 grid gap-8 lg:grid-cols-2">
        <section class="border border-beige bg-white p-5">
            <h2 class="font-serif text-3xl">Enquiries this year</h2>
            <div class="mt-6 flex h-36 items-end gap-2">
                @php($max = max(1, max($months)))
                @foreach ($months as $month => $total)
                    <div class="flex flex-1 flex-col items-center gap-2">
                        <div class="w-full bg-gold" style="height: {{ max(4, ($total / $max) * 120) }}px"></div>
                        <span class="text-[0.65rem] text-muted">{{ \Illuminate\Support\Carbon::create()->month($month)->format('M') }}</span>
                    </div>
                @endforeach
            </div>
        </section>
        <section class="border border-beige bg-white p-5">
            <h2 class="font-serif text-3xl">Library</h2>
            <p class="mt-4 text-sm text-muted">Stored media {{ \Illuminate\Support\Number::fileSize($storage) }}</p>
            <div class="mt-6 space-y-3">
                @foreach ($recentMedia as $item)
                    <p class="flex justify-between gap-4 text-sm"><span>{{ $item->title }}</span><span class="text-muted">{{ $item->type }}</span></p>
                @endforeach
            </div>
        </section>
    </div>
    <section class="mt-8 border border-beige bg-white p-5">
        <div class="flex items-center justify-between">
            <h2 class="font-serif text-3xl">Recent enquiries</h2>
            <a href="{{ route('admin.enquiries.index') }}" class="text-sm text-gold">View all</a>
        </div>
        <div class="mt-4 divide-y divide-beige">
            @forelse ($recentEnquiries as $enquiry)
                <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="flex items-center justify-between py-3 text-sm">
                    <span>{{ $enquiry->name }} · {{ $enquiry->service }}</span>
                    <span class="text-muted">{{ $enquiry->statusLabel() }}</span>
                </a>
            @empty
                <p class="py-6 text-sm text-muted">No enquiries yet.</p>
            @endforelse
        </div>
    </section>
@endsection
