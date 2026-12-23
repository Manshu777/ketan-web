<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $services = Service::query()->active()->orderBy('sort_order')->pluck('title')->all();
        $categories = Category::query()->active()->orderBy('sort_order')->pluck('name')->all();
        $interests = array_values(array_unique([...$services, ...$categories]));
        $isBookingPopup = $this->boolean('booking_popup');

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,30}$/'],
            'service' => $interests === []
                ? ['nullable', 'string', 'max:160']
                : [$isBookingPopup ? 'required' : 'nullable', 'string', Rule::in($interests)],
            'event_date' => [$isBookingPopup ? 'required' : 'nullable', 'date', 'after_or_equal:today'],
            'event_location' => [$isBookingPopup ? 'required' : 'nullable', 'string', 'max:180'],
            'budget' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:5000'],
            'company' => ['nullable', 'max:0'],
            'started_at' => ['required', 'integer'],
            'booking_popup' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Enter a phone number our team can call or message.',
            'service.in' => 'Choose a photography service from the list.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (filled($this->input('company'))) {
                $validator->errors()->add('message', 'The form could not be submitted.');
            }

            $started = (int) $this->input('started_at');
            $elapsed = now()->timestamp - $started;

            if ($started < 1 || $elapsed < (int) config('studio.enquiry_min_seconds', 2) || $elapsed > 21600) {
                $validator->errors()->add('message', 'Please wait a moment and submit the form again.');
            }
        });
    }
}
