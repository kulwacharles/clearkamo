<?php

namespace App\Livewire\Frontend;

use App\Models\BusinessInquiry;
use App\Models\SiteContent;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

/** Saves program inquiries and call requests to Admin → Business Inquiries. */
class InquiryForm extends Component
{
    #[Locked]
    public string $mode = 'inquiry';

    public string $full_name = '';
    public string $email = '';
    public string $company_name = '';
    public string $focus = '';
    public string $timeframe = '';
    public string $details = '';
    public string $topic = '';
    public string $website = ''; // Honeypot: real visitors never see or fill this.
    public bool $submitted = false;

    public function mount(string $mode = 'inquiry'): void
    {
        $this->mode = $mode === 'call' ? 'call' : 'inquiry';
        $this->focus = $this->focusAreas()[0] ?? '';
        $timeframes = SiteContent::lines('call_timeframes');
        $this->timeframe = $timeframes[1] ?? $timeframes[0] ?? '';
    }

    protected function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'company_name' => ['required', 'string', 'min:2', 'max:255'],
            'focus' => ['required', Rule::in($this->focusAreas())],
            'timeframe' => [Rule::requiredIf($this->mode === 'call'), Rule::in(SiteContent::lines('call_timeframes'))],
            'details' => ['nullable', 'string', 'max:5000'],
            'topic' => ['nullable', 'string', 'max:255'],
        ];
    }

    protected function validationAttributes(): array
    {
        return ['full_name' => 'name', 'company_name' => 'organisation', 'focus' => 'focus area'];
    }

    private function focusAreas(): array
    {
        return SiteContent::lines($this->mode === 'call' ? 'call_focus' : 'inquiry_focus');
    }

    public function submit(): void
    {
        $data = $this->validate();

        if ($this->website !== '') {
            $this->submitted = true;

            return;
        }

        $key = 'inquiry-form:'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('form', 'Too many requests. Please try again in a few minutes, or email us.');

            return;
        }
        RateLimiter::hit($key, 600);

        $summary = array_filter([
            'Type: '.($this->mode === 'call' ? 'Call request' : 'Program inquiry / RFP'),
            'Focus: '.$data['focus'],
            $this->mode === 'call' ? 'Preferred timeframe: '.$data['timeframe'] : null,
            filled($data['topic']) ? 'Project of interest: '.$data['topic'] : null,
            filled($data['details']) ? 'Details: '.$data['details'] : null,
        ]);

        BusinessInquiry::create([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'company_name' => $data['company_name'],
            'business_summary' => implode("\n", $summary),
            'status' => 'new',
        ]);

        $this->reset('full_name', 'email', 'company_name', 'details', 'topic');
        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.frontend.inquiry-form', [
            'focusAreas' => $this->focusAreas(),
            'timeframes' => SiteContent::lines('call_timeframes'),
        ]);
    }
}
