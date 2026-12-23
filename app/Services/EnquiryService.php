<?php

namespace App\Services;

use App\Mail\EnquirySubmitted;
use App\Models\Enquiry;
use App\Support\Site;
use Illuminate\Support\Facades\Mail;

class EnquiryService
{
    public function __construct(private Site $site) {}

    public function store(array $data, ?string $ip, ?string $userAgent): Enquiry
    {
        $enquiry = Enquiry::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'service' => $data['service'] ?? null,
            'event_date' => $data['event_date'] ?? null,
            'event_location' => $data['event_location'] ?? null,
            'budget' => $data['budget'] ?? null,
            'message' => $data['message'],
            'status' => 'new',
            'ip_address' => $ip,
            'user_agent' => $userAgent ? mb_substr($userAgent, 0, 1000) : null,
        ]);

        if ($this->site->bool('notify_enquiries')) {
            $recipient = (string) $this->site->get('notify_email');

            if (filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                Mail::to($recipient)->send(new EnquirySubmitted($enquiry));
            }
        }

        return $enquiry;
    }
}
