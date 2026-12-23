@include('public.partials.booking', [
    'heading' => $section->heading ?: "Let's Create Something Beautiful.",
    'body' => $section->content('body', 'Every picture tells a story. Let us capture yours.'),
    'image' => ($homeCategories->firstWhere('slug', 'wedding') ?? $homeCategories->first())?->coverUrl(),
])
