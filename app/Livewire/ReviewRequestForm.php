<?php

namespace App\Livewire;

use App\Mail\ContactUsMessageSent;
use App\Models\ContactUsMessage;
use App\Rules\EmailOrPhone;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Spatie\Honeypot\Http\Livewire\Concerns\HoneypotData;
use Spatie\Honeypot\Http\Livewire\Concerns\UsesSpamProtection;
use Throwable;

class ReviewRequestForm extends Component
{
    use UsesSpamProtection;

    public string $website = '';

    public string $contact = '';

    public string $message = '';

    public bool $terms = false;

    #[Locked]
    public bool $sent = false;

    public HoneypotData $extraFields;

    public function mount(): void
    {
        $this->extraFields = new HoneypotData;
    }

    public function submit(): void
    {
        $this->protectAgainstSpam();

        $this->website = Str::trim($this->website);
        $this->contact = Str::squish($this->contact);
        $this->message = Str::trim($this->message);

        $this->validate();

        $isEmail = str_contains($this->contact, '@');

        $enquiry = ContactUsMessage::create([
            'website' => $this->website ?: null,
            'email' => $isEmail ? $this->contact : null,
            'phone' => $isEmail ? null : $this->contact,
            'question' => $this->message ?: null,
            'terms' => $this->terms,
        ]);

        $this->notify($enquiry);

        $this->sent = true;
    }

    public function render(): View
    {
        return view('livewire.review-request-form');
    }

    /**
     * @return array<string, list<mixed>>
     */
    protected function rules(): array
    {
        return [
            'website' => ['string', 'max:255'],
            'contact' => ['required', 'string', 'max:255', new EmailOrPhone],
            'message' => ['string', 'max:1000'],
            'terms' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'website.max' => __('site.contact.errors.website_max'),
            'contact.required' => __('site.contact.errors.contact_required'),
            'contact.max' => __('site.contact.errors.contact_invalid'),
            'message.max' => __('site.contact.errors.message_max'),
            'terms.accepted' => __('site.contact.errors.terms_accepted'),
        ];
    }

    /**
     * The enquiry is already saved, so a failed email is reported without telling the visitor it failed.
     */
    private function notify(ContactUsMessage $enquiry): void
    {
        try {
            Mail::to(config('site.email'))->send(new ContactUsMessageSent($enquiry));
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
