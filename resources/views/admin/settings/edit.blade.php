@extends('layouts.admin')
@section('title', 'Settings')
@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="grid max-w-3xl gap-8">
        @csrf @method('PUT')
        <fieldset class="space-y-4 border border-beige bg-white p-5">
            <legend class="px-2 font-serif text-2xl">Brand</legend>
            @foreach (['site_name' => 'Website name', 'tagline' => 'Tagline', 'owner_name' => 'Owner name', 'owner_role' => 'Owner role', 'copyright_name' => 'Copyright name'] as $key => $label)
                <label class="block"><span class="admin-label">{{ $label }}</span><input name="{{ $key }}" value="{{ old($key, $settings[$key] ?? '') }}" class="admin-input"></label>
            @endforeach
            <label class="block"><span class="admin-label">Footer text</span><textarea name="footer_text" class="admin-textarea">{{ old('footer_text', $settings['footer_text'] ?? '') }}</textarea></label>
            <label class="block"><span class="admin-label">Light logo</span><input type="file" name="logo_light_file" class="admin-input"></label>
            <label class="block"><span class="admin-label">Dark logo</span><input type="file" name="logo_dark_file" class="admin-input"></label>
            <label class="block"><span class="admin-label">Favicon</span><input type="file" name="favicon_file" class="admin-input"></label>
            <div class="grid gap-3 sm:grid-cols-3">
                @foreach (['color_ink' => 'Ink', 'color_ink_soft' => 'Soft ink', 'color_gold' => 'Gold', 'color_ivory' => 'Ivory', 'color_beige' => 'Beige', 'color_muted' => 'Muted'] as $key => $label)
                    <label class="block"><span class="admin-label">{{ $label }}</span><input name="{{ $key }}" value="{{ old($key, $settings[$key] ?? '') }}" class="admin-input"></label>
                @endforeach
            </div>
        </fieldset>
        <fieldset class="space-y-4 border border-beige bg-white p-5">
            <legend class="px-2 font-serif text-2xl">Contact</legend>
            @foreach (['email' => 'Email', 'phone' => 'Phone', 'whatsapp' => 'WhatsApp', 'address' => 'Address', 'city' => 'City', 'hours' => 'Hours', 'maps_embed_url' => 'Google Maps embed URL'] as $key => $label)
                <label class="block"><span class="admin-label">{{ $label }}</span><input name="{{ $key }}" value="{{ old($key, $settings[$key] ?? '') }}" class="admin-input"></label>
            @endforeach
        </fieldset>
        <fieldset class="space-y-4 border border-beige bg-white p-5">
            <legend class="px-2 font-serif text-2xl">Social</legend>
            @foreach ($socialLinks as $link)
                <div class="grid gap-3 sm:grid-cols-[1fr_2fr_auto]">
                    <input name="social[{{ $link->id }}][label]" value="{{ old('social.'.$link->id.'.label', $link->label) }}" class="admin-input">
                    <input name="social[{{ $link->id }}][url]" value="{{ old('social.'.$link->id.'.url', $link->url) }}" class="admin-input">
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="social[{{ $link->id }}][is_active]" value="1" @checked(old('social.'.$link->id.'.is_active', $link->is_active))> Show</label>
                </div>
            @endforeach
        </fieldset>
        <fieldset class="space-y-4 border border-beige bg-white p-5">
            <legend class="px-2 font-serif text-2xl">SEO & email</legend>
            <label class="block"><span class="admin-label">Default title</span><input name="seo_title" value="{{ old('seo_title', $settings['seo_title'] ?? '') }}" class="admin-input"></label>
            <label class="block"><span class="admin-label">Default description</span><textarea name="seo_description" class="admin-textarea">{{ old('seo_description', $settings['seo_description'] ?? '') }}</textarea></label>
            <label class="block"><span class="admin-label">Google Analytics ID</span><input name="ga_measurement_id" value="{{ old('ga_measurement_id', $settings['ga_measurement_id'] ?? '') }}" class="admin-input" placeholder="G-XXXXXXXX"></label>
            <label class="block"><span class="admin-label">Search Console token</span><input name="gsc_verification" value="{{ old('gsc_verification', $settings['gsc_verification'] ?? '') }}" class="admin-input"></label>
            <label class="flex gap-2 text-sm"><input type="checkbox" name="notify_enquiries" value="1" @checked(old('notify_enquiries', ($settings['notify_enquiries'] ?? '0') === '1'))> Email the team when an enquiry arrives</label>
            <label class="block"><span class="admin-label">Notification email</span><input name="notify_email" value="{{ old('notify_email', $settings['notify_email'] ?? '') }}" class="admin-input"></label>
            <label class="block"><span class="admin-label">Instagram token</span><input name="instagram_token" class="admin-input" placeholder="{{ $hasInstagramToken ? 'A token is saved. Enter a new one to replace it.' : 'Optional' }}"></label>
        </fieldset>
        <fieldset class="space-y-4 border border-beige bg-white p-5">
            <legend class="px-2 font-serif text-2xl">Statistics</legend>
            <p class="text-sm text-muted">Leave these blank until the numbers are real. Empty statistics are not shown on the website.</p>
            @foreach ([1, 2, 3] as $index)
                <div class="grid gap-3 sm:grid-cols-2">
                    <input name="stat_{{ $index }}_label" value="{{ old('stat_'.$index.'_label', $settings['stat_'.$index.'_label'] ?? '') }}" class="admin-input" placeholder="Label">
                    <input name="stat_{{ $index }}_value" value="{{ old('stat_'.$index.'_value', $settings['stat_'.$index.'_value'] ?? '') }}" class="admin-input" placeholder="Value">
                </div>
            @endforeach
        </fieldset>
        <fieldset class="space-y-4 border border-beige bg-white p-5">
            <legend class="px-2 font-serif text-2xl">Legal</legend>
            <label class="block"><span class="admin-label">Privacy policy</span><textarea name="privacy" class="admin-textarea min-h-40">{{ old('privacy', $privacy?->content('body')) }}</textarea></label>
            <label class="block"><span class="admin-label">Terms & conditions</span><textarea name="terms" class="admin-textarea min-h-40">{{ old('terms', $terms?->content('body')) }}</textarea></label>
        </fieldset>
        <button class="btn btn-gold w-fit" type="submit">Save settings</button>
    </form>
@endsection
