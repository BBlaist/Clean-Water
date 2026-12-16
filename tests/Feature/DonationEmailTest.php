<?php

use App\Models\Donation;
use App\Models\Project;
use App\Models\User;
use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use Illuminate\Mail\Transport\ResendTransport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use Resend\Client;
use Resend\Transporters\HttpTransporter;
use Resend\ValueObjects\ApiKey;
use Resend\ValueObjects\Transporter\BaseUri;
use Resend\ValueObjects\Transporter\Headers;
use Symfony\Component\Mailer\Exception\TransportException;

beforeEach(function () {
    $this->withoutVite();
    $this->supporter = User::factory()->create();
    $this->project = Project::create([
        'name' => 'India River Cleanup',
        'short_description' => 'Remove plastic from rivers.',
        'image_path' => 'images/project-india.jpeg',
    ]);
    $this->checkout = [
        'donation-name' => 'Jamie Test',
        'donation-email' => 'checkout@example.test',
        'donation-project' => $this->project->id,
        'donation-frequency' => 'once',
        'donation-amount' => '15.75',
    ];
});

test('one confirmation and one private receipt use the same paid donation', function (string $frequency, bool $complete) {
    config(['mail.default' => 'array']);
    if ($complete) {
        $this->supporter->receiptDetails()->create([
            'full_legal_name' => 'Private Full Name',
            'street_address' => 'Private Street 12',
            'postal_code' => '1234 AB',
            'city' => 'Rotterdam',
            'country_code' => 'NL',
        ]);
    }

    $this->checkout['donation-frequency'] = $frequency;
    $response = $this->actingAs($this->supporter)->from('/profile')->post('/donations', $this->checkout);
    $response->assertRedirect('/profile')->assertSessionHas('donation_success', true)
        ->assertSessionMissing('donation_email_failed');

    $donation = Donation::sole();
    $receipt = DB::table('receipts')->sole();
    expect($donation->name)->toBe('Jamie Test')
        ->and($donation->email)->toBe('checkout@example.test')
        ->and($donation->paid_at)->not->toBeNull()
        ->and($donation->payment_reference)->toStartWith('DEMO-')
        ->and($receipt->donation_id)->toBe($donation->id)
        ->and($receipt->user_id)->toBe($this->supporter->id)
        ->and($receipt->amount_cents)->toBe(1575);

    $email = Mail::mailer()->getSymfonyTransport()->messages()->sole()->getOriginalMessage();
    expect($email->getTo()[0]->getAddress())->toBe('checkout@example.test')
        ->and($email->getSubject())->toBe('Donation Receipt')
        ->and($email->getAttachments())->toBeEmpty()
        ->and($email->getHtmlBody())->toContain('Jamie Test', 'India River Cleanup', '€15,75',
            $frequency === 'once' ? 'One-time donation' : 'Monthly donation')
        ->not->toContain('Private Street', 'Private Full Name', '/download');

    $this->get(route('projects'))->assertOk()->assertSeeText('You donated');
    $download = $this->get(route('profile.receipts.download', $receipt->id));
    if ($complete) {
        $download->assertDownload("receipt-{$receipt->id}.pdf");
    } else {
        $download->assertRedirectToRoute('profile.receipts');
    }
})->with(['once', 'monthly'])->with([true, false]);

test('Resend receives one confirmation and mail failure never reverses the donation', function (int $status) {
    config(['mail.default' => 'resend', 'mail.mailers.resend.key' => 'test-only']);
    $mailer = Mail::mailer();
    expect($mailer->getSymfonyTransport())->toBeInstanceOf(ResendTransport::class);
    $body = $status === 200 ? '{"id":"demo-confirmation"}' : '{"statusCode":422,"message":"Test rejection","name":"validation_error"}';
    $http = new MockHandler([new Response($status, ['Content-Type' => 'application/json'], $body)]);
    $client = new Client(new HttpTransporter(
        new HttpClient(['handler' => $http]),
        BaseUri::from('resend.invalid'),
        Headers::withAuthorization(ApiKey::from('test-only')),
    ));
    $mailer->setSymfonyTransport(new ResendTransport($client));

    Exceptions::fake();
    $response = $this->actingAs($this->supporter)->from('/profile')->post('/donations', $this->checkout);
    $response->assertRedirect('/profile')->assertSessionHas('donation_success', true);
    $this->assertDatabaseCount('donations', 1);
    $this->assertDatabaseCount('receipts', 1);

    $payload = json_decode((string) $http->getLastRequest()->getBody(), true, flags: JSON_THROW_ON_ERROR);
    expect($payload['to'])->toBe(['checkout@example.test'])
        ->and($payload['html'])->toContain('India River Cleanup', '€15,75');
    if ($status === 200) {
        $response->assertSessionMissing('donation_email_failed');
    } else {
        $response->assertSessionHas('donation_email_failed', true);
        Exceptions::assertReported(TransportException::class);
        $this->get('/profile')->assertSeeText("You don't need to donate again.");
    }
})->with([200, 422]);

test('guests can donate once without logging in and cannot claim an account by email', function (string $origin) {
    config(['mail.default' => 'array']);
    $this->checkout['donation-email'] = $this->supporter->email;
    $this->checkout['user_id'] = $this->supporter->id;
    $this->from($origin)->post('/donations', $this->checkout)
        ->assertRedirect($origin)->assertSessionHas('donation_success', true)
        ->assertSessionMissing('donation_receipt_id')->assertSessionMissing('donation_email_failed');
    $this->assertGuest();
    $donation = Donation::sole();
    expect($donation->user_id)->toBeNull()
        ->and($donation->subscription_id)->toBeNull()
        ->and($donation->paid_at)->not->toBeNull();
    $this->assertDatabaseCount('receipts', 0);
    $message = Mail::mailer()->getSymfonyTransport()->messages()->sole()->getOriginalMessage();
    expect($message->getTo()[0]->getAddress())->toBe($this->supporter->email)
        ->and($message->getHtmlBody())->toContain('Jamie Test', 'India River Cleanup', '€15,75');
    $page = $this->get($origin)->assertOk()->assertSee('data-donation-success="1"', false)
        ->assertDontSeeText(['Download receipt (PDF)', 'Fill in receipt details']);
    expect(substr_count($page->getContent(), 'id="donation-popup"'))->toBe(1);
    $this->get('/projects')->assertSeeText('You donated');
    $this->actingAs($this->supporter)->get('/projects')->assertDontSeeText('You donated');
})->with(['/', '/projects']);

test('monthly donations require an account and validation reopens the popup', function () {
    Mail::fake();
    $this->checkout['donation-frequency'] = 'monthly';
    $this->followingRedirects()->from('/projects')->post('/donations', $this->checkout)
        ->assertOk()->assertSee('data-donation-errors="1"', false)
        ->assertSeeText('Sign in for monthly donations or choose a one-time donation.');
    $this->assertDatabaseCount('donations', 0);
    $this->assertDatabaseCount('subscriptions', 0);
    Mail::assertNothingSent();
});

test('project badges only identify the signed-in supporter’s paid projects', function () {
    Mail::fake();
    $this->actingAs($this->supporter)->get('/projects')->assertDontSeeText('You donated');
    $this->post('/donations', $this->checkout)->assertSessionHas('donation_success');
    $this->get('/projects')->assertSeeText('You donated');
    $this->actingAs(User::factory()->create())->get('/projects')->assertDontSeeText('You donated');
    Donation::sole()->update(['paid_at' => null]);
    $this->actingAs($this->supporter)->get('/projects')->assertDontSeeText('You donated');
});
