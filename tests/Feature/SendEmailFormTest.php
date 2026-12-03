<?php

namespace Tests\Feature;

use App\Livewire\SendEmailForm;
use App\Mail\SendEmail;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class SendEmailFormTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Storage::fake('local');
        config(['livewire.temporary_file_upload.disk' => 'local']);
    }

    public function test_required_fields_and_privacy_consent_are_validated_before_sending(): void
    {
        Livewire::test(SendEmailForm::class)
            ->call('submit')
            ->assertHasErrors([
                'name' => 'required',
                'email' => 'required',
                'phone' => 'required',
                'message' => 'required',
                'isCheckedAdatkezeles' => 'accepted',
            ]);

        Mail::assertNothingSent();
    }

    public function test_invalid_email_address_prevents_sending(): void
    {
        Livewire::test(SendEmailForm::class)
            ->set($this->validContactDetails())
            ->set('email', 'invalid-email')
            ->call('submit')
            ->assertHasErrors(['email' => 'email']);

        Mail::assertNothingSent();
    }

    public function test_privacy_consent_is_required_even_when_contact_details_are_valid(): void
    {
        Livewire::test(SendEmailForm::class)
            ->set($this->validContactDetails())
            ->set('isCheckedAdatkezeles', false)
            ->call('submit')
            ->assertHasErrors(['isCheckedAdatkezeles' => 'accepted']);

        Mail::assertNothingSent();
    }

    public function test_unsupported_attachment_type_prevents_sending(): void
    {
        Livewire::test(SendEmailForm::class)
            ->set($this->validContactDetails())
            ->set('attachments', [UploadedFile::fake()->createWithContent('notes.txt', 'Plain text attachment')])
            ->call('submit')
            ->assertHasErrors(['attachments.0' => 'mimes']);

        Mail::assertNothingSent();
    }

    public function test_valid_message_is_sent_and_redirects_to_the_confirmation_page(): void
    {
        Livewire::test(SendEmailForm::class)
            ->set($this->validContactDetails())
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect('/sikeres-uzenetkuldes')
            ->assertSet('name', null)
            ->assertSet('email', null)
            ->assertSet('phone', null)
            ->assertSet('message', null)
            ->assertSet('isCheckedAdatkezeles', false)
            ->assertSet('attachments', []);

        Mail::assertSent(SendEmail::class, function (SendEmail $mail): bool {
            $mail->assertSeeInHtml('Teszt Elek');
            $mail->assertSeeInHtml('test@example.com');
            $mail->assertSeeInHtml('+36 30 123 4567');
            $mail->assertSeeInHtml('Villanyszerelési ajánlatot szeretnék kérni.');

            return $mail->hasTo('info@krisz-vill.hu');
        });
        Mail::assertSentCount(1);
    }

    public function test_pdf_attachment_is_included_in_the_contact_message(): void
    {
        $attachment = UploadedFile::fake()->createWithContent('alaprajz.pdf', "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF");

        $component = Livewire::test(SendEmailForm::class)
            ->set($this->validContactDetails())
            ->set('attachments', [$attachment]);

        $uploadedAttachment = $component->get('attachments')[0];

        $component->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect('/sikeres-uzenetkuldes');

        Mail::assertSent(SendEmail::class, function (SendEmail $mail) use ($uploadedAttachment): bool {
            return $mail->hasTo('info@krisz-vill.hu')
                && $mail->hasAttachment($uploadedAttachment->getRealPath(), [
                    'as' => 'alaprajz.pdf',
                    'mime' => 'application/pdf',
                ]);
        });
        Mail::assertSentCount(1);
    }

    private function validContactDetails(): array
    {
        return [
            'name' => 'Teszt Elek',
            'email' => 'test@example.com',
            'phone' => '+36 30 123 4567',
            'message' => 'Villanyszerelési ajánlatot szeretnék kérni.',
            'isCheckedAdatkezeles' => true,
        ];
    }
}
