<?php

use App\Mail\PhpMailerTransport;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use Symfony\Component\Mailer\Exception\TransportException;

test('PHPMailer submits the checkout confirmation and preserves the donation on an SMTP rejection',
    function (bool $signedIn, bool $accepted) {
        $this->withoutVite();
        Exceptions::fake();
        config([
            'mail.default' => 'phpmailer',
            'mail.from.address' => 'donations@example.test',
            'mail.mailers.phpmailer.scheme' => 'smtp',
            'mail.mailers.phpmailer.port' => 587,
        ]);

        $mailer = Mail::mailer();
        expect($mailer->getSymfonyTransport())->toBeInstanceOf(PhpMailerTransport::class);

        $client = Mockery::mock(PHPMailer::class)->makePartial();
        $smtp = Mockery::mock(SMTP::class);
        $client->shouldReceive('smtpConnect')->once()->andReturnTrue();
        $client->shouldReceive('getSMTPInstance')->once()->andReturn($smtp);
        $client->shouldReceive('smtpClose')->atLeast()->once();
        $smtp->shouldReceive('mail')->once()->with('donations@example.test')->andReturnTrue();
        $smtp->shouldReceive('recipient')->once()->with('donor@example.test')->andReturnTrue();
        $smtp->shouldReceive('data')->once()->withArgs(function (string $mime): bool {
            $decoded = quoted_printable_decode($mime);

            return str_contains($mime, 'Subject: Donation Receipt')
                && str_contains($decoded, 'Beach cleanup')
                && str_contains($decoded, '€12,50');
        })->andReturn($accepted);

        $mailer->setSymfonyTransport(new PhpMailerTransport($client, config('mail.mailers.phpmailer')));
        expect($client->SMTPSecure)->toBe(PHPMailer::ENCRYPTION_STARTTLS);

        $project = Project::create([
            'name' => 'Beach cleanup',
            'short_description' => 'Cleaner beaches',
            'image_path' => 'images/projects-banner.webp',
        ]);
        if ($signedIn) {
            $this->actingAs(User::factory()->create());
        }

        $response = $this->from('/projects')->post('/donations', [
            'donation-name' => 'Sample Donor',
            'donation-email' => 'donor@example.test',
            'donation-project' => $project->id,
            'donation-frequency' => $signedIn ? 'monthly' : 'once',
            'donation-amount' => '12.50',
        ]);

        $response->assertRedirect('/projects')->assertSessionHas('donation_success', true);
        $this->assertDatabaseCount('donations', 1);
        $this->assertDatabaseCount('receipts', $signedIn ? 1 : 0);

        if ($accepted) {
            $response->assertSessionMissing('donation_email_failed');
            Exceptions::assertNothingReported();
        } else {
            $response->assertSessionHas('donation_email_failed', true);
            Exceptions::assertReported(TransportException::class);
        }
    })->with([true, false])->with([true, false]);
