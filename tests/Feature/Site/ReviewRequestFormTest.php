<?php

use App\Livewire\ReviewRequestForm;
use App\Mail\ContactUsMessageSent;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

beforeEach(function () {
    Mail::fake();
    config(['honeypot.enabled' => false]);
});

it('saves and emails a request', function (string $email) {
    Livewire::test(ReviewRequestForm::class)
        ->set('website', 'jusulapa.lv')
        ->set('email', $email)
        ->set('message', 'Gribu jaunu lapu')
        ->set('terms', true)
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('sent', true);

    $this->assertDatabaseHas('contact_us_messages', [
        'website' => 'jusulapa.lv',
        'email' => 'anna@example.lv',
        'question' => 'Gribu jaunu lapu',
        'terms' => true,
    ]);
    Mail::assertSent(ContactUsMessageSent::class, 'linards@slmedia.lv');
})->with([
    'typed' => 'anna@example.lv',
    'copied with spaces around it' => "\u{00A0}anna@example.lv ",
]);

it('tells which language the visitor used', function (string $locale, string $language) {
    app()->setLocale($locale);
    $form = Livewire::test(ReviewRequestForm::class);
    app()->setLocale(config('app.locale'));

    $form->set('email', 'anna@example.lv')->set('terms', true)->call('submit')->assertHasNoErrors();

    $this->assertDatabaseHas('contact_us_messages', ['email' => 'anna@example.lv', 'locale' => $locale]);
    Mail::assertSent(ContactUsMessageSent::class, function (ContactUsMessageSent $mail) use ($language) {
        $mail->assertSeeInOrderInHtml(['Valoda', $language]);

        return true;
    });
})->with([
    'Latvian' => ['lv', 'Latviešu'],
    'English' => ['en', 'Angļu'],
]);

it('rejects anything that is not an email', function (string $email) {
    Livewire::test(ReviewRequestForm::class)
        ->set('email', $email)
        ->set('terms', true)
        ->call('submit')
        ->assertHasErrors('email');

    $this->assertDatabaseEmpty('contact_us_messages');
    Mail::assertNothingSent();
})->with([
    'nothing' => '',
    'only spaces' => '   ',
    'unfinished email' => 'anna@',
    'a name' => 'Anna',
    'phone number' => '+371 28 324 128',
]);

it('requires consent', function () {
    Livewire::test(ReviewRequestForm::class)
        ->set('email', 'anna@example.lv')
        ->call('submit')
        ->assertHasErrors('terms');

    $this->assertDatabaseEmpty('contact_us_messages');
});

it('rejects text that is too long', function (string $field, int $limit) {
    Livewire::test(ReviewRequestForm::class)
        ->set('email', 'anna@example.lv')
        ->set('terms', true)
        ->set($field, str_repeat('a', $limit + 1))
        ->call('submit')
        ->assertHasErrors($field);
})->with([['website', 255], ['message', 1000]]);

it('accepts a request without a website or message', function () {
    Livewire::test(ReviewRequestForm::class)
        ->set('email', 'anna@example.lv')
        ->set('website', '  ')
        ->set('terms', true)
        ->call('submit')
        ->assertSet('sent', true);

    $this->assertDatabaseHas('contact_us_messages', ['email' => 'anna@example.lv', 'website' => null, 'question' => null]);
});

it('still reports success when the email cannot be sent', function () {
    Exceptions::fake();
    Mail::shouldReceive('to->send')->andThrow(new RuntimeException('Mail server down'));

    Livewire::test(ReviewRequestForm::class)
        ->set('email', 'anna@example.lv')
        ->set('terms', true)
        ->call('submit')
        ->assertSet('sent', true);

    $this->assertDatabaseCount('contact_us_messages', 1);
    Exceptions::assertReported(RuntimeException::class);
});

it('stops automated submissions', function () {
    config(['honeypot.enabled' => true]);

    Livewire::test(ReviewRequestForm::class)
        ->set('email', 'anna@example.lv')
        ->set('terms', true)
        ->call('submit')
        ->assertForbidden();

    $this->assertDatabaseEmpty('contact_us_messages');
});

it('shows errors in the language of the page', function () {
    app()->setLocale('lv');

    Livewire::test(ReviewRequestForm::class)
        ->call('submit')
        ->assertSee('Norādiet e-pastu, lai varam atbildēt')
        ->assertSee('nepieciešama jūsu piekrišana');
});

it('lets Linards reply straight to the customer', function () {
    Livewire::test(ReviewRequestForm::class)
        ->set('email', 'anna@example.lv')
        ->set('terms', true)
        ->call('submit');

    Mail::assertSent(ContactUsMessageSent::class, fn (ContactUsMessageSent $mail) => $mail->hasReplyTo('anna@example.lv'));
});

it('emails only the fields that were filled in, as plain text', function () {
    Livewire::test(ReviewRequestForm::class)
        ->set('email', 'anna@example.lv')
        ->set('message', '<script>alert(1)</script>')
        ->set('terms', true)
        ->call('submit');

    Mail::assertSent(ContactUsMessageSent::class, function (ContactUsMessageSent $mail) {
        $mail->assertSeeInHtml('anna@example.lv')
            ->assertSeeInHtml('<script>alert(1)</script>')
            ->assertDontSeeInHtml('<script>', false)
            ->assertDontSeeInHtml('Mājaslapa:');

        return true;
    });
});

it('offers the form on every public page', function (string $url, string $heading) {
    $this->get($url)
        ->assertSeeLivewire(ReviewRequestForm::class)
        ->assertSee($heading)
        ->assertSee('id="contact"', false)
        ->assertSee('livewire.', false)
        ->assertSee('data-update-uri', false);
})->with([
    'homepage' => ['/', 'Kāda ir jūsu mājaslapa tagad?'],
    'English homepage' => ['/en', 'What is your website like today?'],
    'projects' => ['/darbi', 'Kāda ir jūsu mājaslapa tagad?'],
    'not found page' => ['/nav-tadas-lapas', 'Kāda ir jūsu mājaslapa tagad?'],
]);
