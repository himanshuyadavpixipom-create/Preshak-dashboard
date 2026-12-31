<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Services\Providers\Fast2SmsProvider;
use App\Services\Providers\SmsProviderResolver;
use App\Services\Providers\TwilioSmsProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class Fast2SmsProviderTest extends TestCase
{
    use RefreshDatabase;

    private function configure(): void
    {
        foreach ([
            'sms_driver' => 'fast2sms',
            'sms_active' => '1',
            'sms_simulate' => '0',
            'fast2sms_api_key' => 'fake-key',
            'fast2sms_sender_id' => 'TESTID',
        ] as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value, 'type' => in_array($key, ['sms_active', 'sms_simulate']) ? 'boolean' : 'string']);
        }
    }

    public function test_twilio_is_the_default_and_fast2sms_is_selectable(): void
    {
        $this->assertInstanceOf(TwilioSmsProvider::class, SmsProviderResolver::resolve());
        $this->configure();
        $this->assertInstanceOf(Fast2SmsProvider::class, SmsProviderResolver::resolve());
    }

    public function test_approved_template_request_is_submitted_with_ordered_variables(): void
    {
        $this->configure();
        Http::fake(['https://www.fast2sms.com/dev/bulkV2' => Http::response(['return' => true, 'request_id' => 'S-test'], 200)]);
        $result = app(Fast2SmsProvider::class)->send('+91 98765 43210', 'Preview', null, [
            'provider_template_id' => '10001',
            'content_variables' => '{"2":"Tomorrow","1":"Asha"}',
        ]);

        $this->assertTrue($result['success']);
        $this->assertSame('S-test', $result['message_id']);
        Http::assertSent(fn ($request) =>
            $request->hasHeader('authorization', 'fake-key')
            && $request['route'] === 'dlt'
            && $request['sender_id'] === 'TESTID'
            && $request['numbers'] === '9876543210'
            && $request['message'] === '10001'
            && $request['variables_values'] === 'Asha|Tomorrow'
        );
    }

    public function test_missing_template_and_non_indian_number_do_not_send(): void
    {
        $this->configure();
        Http::fake();
        $provider = app(Fast2SmsProvider::class);
        $this->assertFalse($provider->send('9876543210', 'Text')['success']);
        $this->assertFalse($provider->send('+14155550100', 'Text', null, ['provider_template_id' => '10001'])['success']);
        Http::assertNothingSent();
    }

    public function test_simulation_does_not_contact_gateway(): void
    {
        $this->configure();
        Setting::where('key', 'sms_simulate')->update(['value' => '1']);
        Http::fake();
        $result = app(Fast2SmsProvider::class)->send('9876543210', 'Text');
        $this->assertTrue($result['success']);
        $this->assertStringStartsWith('sim_fast2sms_', $result['message_id']);
        Http::assertNothingSent();
    }

    public function test_rejected_gateway_request_is_not_marked_successful(): void
    {
        $this->configure();
        Http::fake(['https://www.fast2sms.com/dev/bulkV2' => Http::response(['return' => false], 200)]);
        $result = app(Fast2SmsProvider::class)->send('9876543210', 'Text', null, ['provider_template_id' => '10001']);
        $this->assertFalse($result['success']);
        $this->assertNull($result['message_id']);
    }
}
