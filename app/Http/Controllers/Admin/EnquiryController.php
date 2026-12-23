<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Enquiry::class);

        $query = Enquiry::query();

        if ($search = $request->string('q')->toString()) {
            $query->where(function ($inner) use ($search) {
                $inner->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('service', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && array_key_exists($request->string('status')->toString(), Enquiry::STATUSES)) {
            $query->where('status', $request->string('status')->toString());
        }

        return view('admin.enquiries.index', [
            'enquiries' => $query->latest()->paginate(20)->withQueryString(),
            'statuses' => Enquiry::STATUSES,
        ]);
    }

    public function show(Enquiry $enquiry): View
    {
        $this->authorize('view', $enquiry);

        return view('admin.enquiries.show', [
            'enquiry' => $enquiry->load('notes.author'),
            'statuses' => Enquiry::STATUSES,
        ]);
    }

    public function update(Request $request, Enquiry $enquiry, ActivityLogger $activity): RedirectResponse
    {
        $this->authorize('update', $enquiry);
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(Enquiry::STATUSES))],
        ]);
        $enquiry->update($data);
        $activity->log('enquiry.updated', $enquiry, ['status' => $enquiry->status]);

        return back()->with('status', 'Enquiry updated.');
    }

    public function note(Request $request, Enquiry $enquiry, ActivityLogger $activity): RedirectResponse
    {
        $this->authorize('update', $enquiry);
        $data = $request->validate(['note' => ['required', 'string', 'max:5000']]);
        $enquiry->notes()->create([
            'user_id' => $request->user()->id,
            'note' => $data['note'],
        ]);
        $activity->log('enquiry.note', $enquiry);

        return back()->with('status', 'Note added.');
    }

    public function destroy(Enquiry $enquiry, ActivityLogger $activity): RedirectResponse
    {
        $this->authorize('delete', $enquiry);
        $enquiry->delete();
        $activity->log('enquiry.deleted', $enquiry);

        return redirect()->route('admin.enquiries.index')->with('status', 'Enquiry archived.');
    }

    public function export(Request $request): StreamedResponse
    {
        $this->authorize('viewAny', Enquiry::class);

        $enquiries = Enquiry::query()->latest()->get();

        return response()->streamDownload(function () use ($enquiries) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Email', 'Phone', 'Service', 'Event date', 'Location', 'Budget', 'Status', 'Message', 'Received']);

            foreach ($enquiries as $enquiry) {
                fputcsv($handle, [
                    $enquiry->name,
                    $enquiry->email,
                    $enquiry->phone,
                    $enquiry->service,
                    optional($enquiry->event_date)->toDateString(),
                    $enquiry->event_location,
                    $enquiry->budget,
                    $enquiry->statusLabel(),
                    $enquiry->message,
                    $enquiry->created_at?->toDateTimeString(),
                ]);
            }

            fclose($handle);
        }, 'enquiries-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }
}
