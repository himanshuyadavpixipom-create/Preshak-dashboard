# Fast2SMS SMS integration

Twilio stays the default provider unless changed in Integrations. WhatsApp and email are unchanged.

1. Obtain a Fast2SMS account and API key in its dashboard, enable API access, and configure your registered entity, approved sender ID, DLT message templates and required bindings.
2. In Preshak Integrations choose **Fast2SMS (India)**, enter the API key and approved sender ID, leave SMS Simulation Mode on initially, and save.
3. In Templates configure an active SMS template with the Fast2SMS DLT Manager **Message ID** (not the 19-digit telecom Template ID), a body matching the approved template, and numbered JSON content variables, e.g. `{"1":"{{client_name}}","2":"{{premium_due_date}}"}`. Ensure numbering and order match the approved template. Configure separate templates for other channels.
4. Broadcasts: select the active SMS template from the DLT dropdown when sending through Fast2SMS. The free-form message body applies to other channels. Reminders use their normal active default SMS template and language.
5. Disable simulation only when ready for a consented live recipient and approved template. Check balance and verify delivery through Fast2SMS delivery reports using the stored request ID. Preshak's existing "sent" status means provider acceptance, not verified handset delivery.

The integration sends only approved DLT templates via route=dlt. It intentionally does not provide an unrestricted quick-SMS route or silently fall back to Twilio when a request fails. This avoids accidental extra charges or unapproved business messages. Do not commit API keys. No database migration is required because existing settings and template columns are reused.

API reference: https://www.fast2sms.com/help/dlt-sms-api-guide/

Run `php artisan test --filter=Fast2SmsProviderTest` with the project's dependencies installed; these tests fake HTTP and require no real credentials.
