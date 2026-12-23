<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEnquiryRequest;
use App\Models\Service;
use App\Services\EnquiryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('public.contact', [
            'services' => Service::query()->active()->orderBy('sort_order')->get(),
            'startedAt' => now()->timestamp,
        ]);
    }

    public function store(StoreEnquiryRequest $request, EnquiryService $enquiries): RedirectResponse
    {
        $enquiries->store($request->validated(), $request->ip(), $request->userAgent());

        return redirect()
            ->route('contact')
            ->with('status', 'Thank you. Your enquiry has been received and our team will be in touch.');
    }
}
