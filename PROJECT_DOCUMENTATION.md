# Preshak CRM & Automated Messaging Platform - Complete Documentation

## 1. Project Overview (प्रोजेक्ट का परिचय)
**Preshak** (प्रेषक) एक शक्तिशाली Customer Relationship Management (CRM) और Automated Multi-Channel Notification Platform है। इसे वित्तीय सलाहकारों, बीमा एजेंटों (Insurance Agents), और व्यावसायिक प्रतिष्ठानों के लिए डिज़ाइन किया गया है ताकि वे अपने ग्राहकों (Clients) के महत्वपूर्ण अवसरों (जैसे जन्मतिथि, वैवाहिक वर्षगांठ) और प्रीमियम देय तिथियों (Policy Premium Dues) का ध्यान रख सकें तथा उन्हें ऑटोमैटिक SMS, WhatsApp और Email संदेश भेज सकें।

---

## 2. Technology Stack (प्रौद्योगिकी स्टैक)
- **Backend Framework:** Laravel 13.x (PHP 8.3)
- **Frontend / UI:** Blade Components, Tailwind CSS, JavaScript, Vite
- **Database:** SQLite / MySQL / PostgreSQL (Migration-ready)
- **Third-Party Services & Libraries:**
  - `twilio/sdk`: Twilio SMS एवं WhatsApp Messaging API के लिए
  - `Illuminate\Support\Facades\Mail`: SMTP / Mailer आधारित ईमेल भेजने के लिए
  - `laravel/breeze`: यूजर ऑथेंटिकेशन और प्रोफाइल मैनेजमेंट
  - `npx concurrently`: डेवलपमेंट सर्वर, क्यू (Queue Workers), और संपत्तियों को एक साथ चलाने के लिए

---

## 3. Key Functionalities & Features (प्रमुख विशेषताएँ)

### 3.1 Dashboard & Interactive Calendar (डैशबोर्ड और कैलेंडर)
- **Real-time Statistics:** कुल क्लाइंट्स, भेजे गए मैसेज, पेंडिंग रिमाइंडर्स, और फेल हुए मैसेजेस के आंकड़े।
- **Interactive Calendar Grid:** महीने के हिसाब से सभी ऑटो-जनरेटेड रिमाइंडर्स (Birthday, Anniversary, Premium Due) और त्यौहारों (Festivals) को कलर-कोडिंग के साथ प्रदर्शित करता है।
- **Quick Action Widget:** पेंडिंग रिमाइंडर्स को तुरंत (Single Click या Bulk Dispatch) भेजने की सुविधा।
- **Manual Scan Button:** तुरंत सिस्टम में रिमाइंडर्स स्कैन करने का विकल्प।

### 3.2 Client Management (क्लाइंट प्रबंधन)
- **Detailed Client Profiles:** क्लाइंट का नाम, फोन, व्हाट्सएप नंबर, ईमेल, जन्मतिथि, एनिवर्सरी डेट, पॉलिसी नाम, पॉलिसी नंबर, कंपनी नाम, एड्रेस, और नोट्स।
- **Bulk Import/Export (CSV):** 
  - CSV फ़ाइल से क्लाइंट्स को बल्क में इम्पोर्ट करने की सुविधा।
  - डुप्लीकेट क्लाइंट्स को पॉलिसी नंबर या फोन नंबर से पहचानकर ऑटो-अपडेट करता है।
  - पूरे क्लाइंट डेटाबेस को CSV में एक्सपोर्ट करने का विकल्प।
- **Soft Deletes & Auto Sync:** क्लाइंट अपडेट या डिलीट होने पर संबंधित रिमाइंडर्स अपने आप अपडेट या सिंक हो जाते हैं।

### 3.3 Client Groups & Segmentation (क्लाइंट ग्रुप्स)
- क्लाइंट्स को अलग-अलग श्रेणियों में वर्गीकृत करने की सुविधा (जैसे: VIP Clients, Term Insurance, Health Policy Holders)।
- एक क्लाइंट को एक से अधिक ग्रुप्स में जोड़ा जा सकता है (Many-to-Many Relationship)।

### 3.4 Broadcast Messaging (बल्क ब्रॉडकास्टिंग)
- किसी विशिष्ट ग्रुप के सभी क्लाइंट्स को एक साथ मल्टी-चैनल (SMS, WhatsApp, Email) संदेश भेजने की सुविधा।
- कस्टम सब्जेक्ट और बॉडी के साथ डायनामिक वेरिएबल सपोर्ट (जैसे `{name}`)।

### 3.5 Automated Reminder Engine (स्वचालित रिमाइंडर इंजन)
- **Smart Event Scanning (`crm:scan-reminders`):**
  - रोजाना रात 12:00 बजे (00:00) ऑटोमैटिक स्कैन करता है।
  - आज की जन्म्तिथियाँ, एनिवर्सरीज़ और अगले 7 दिनों में देय (Due) प्रीमियम की पहचान करके `reminders` टेबल में पेंडिंग एंट्रीज़ बनाता है।
  - **Leap Year Handling:** 29 फरवरी वाले जन्मदिनों को भी बिना किसी एरर के हैंडल करता है।
- **Automated Queue Dispatcher (`crm:send-reminders`):**
  - हर 5 मिनट में चलता है और पेंडिंग रिमाइंडर्स को क्यू (SendReminderMessageJob) में भेजकर ऑटोमैटिक डिलीवर करवाता है।

### 3.6 Dynamic Message Templates (मैसेज टेम्पलेट्स)
- SMS, WhatsApp और Email के लिए अलग-अलग टेम्पलेट तैयार करने की सुविधा।
- **Dynamic Placeholders Support:**
  - `{{client_name}}`: क्लाइंट का पूरा नाम
  - `{{company_name}}`: कंपनी का नाम
  - `{{policy_name}}`: पॉलिसी का नाम
  - `{{policy_number}}`: पॉलिसी नंबर
  - `{{premium_due_date}}`: प्रीमियम देय तिथि
  - `{{birthday}}`: जन्मदिन
  - `{{anniversary_date}}`: एनिवर्सरी डेट
  - `{{today_date}}`: आज की तारीख
  - `{{event_date}}`: इवेंट की तारीख
- **Live Preview & Twilio Content Template Support:** Twilio WhatsApp Content SID और Content Variables सपोर्ट।

### 3.7 Delivery Logs & Audit Trail (डिलीवरी लॉिग्स)
- हर एक भेजे गए (Sent) या फेल (Failed) हुए मैसेज का विस्तृत रिकॉर्ड।
- चैनल, रेसिपिएंट, प्रोवाइडर, मैसेज बॉडी, सब्जेक्ट, प्रोवाइडर मैसेज आईडी (`message_id`), डिलीवरी टाइमस्टैम्प, और फेल होने का कारण (Failure Reason) सेव करता है।

### 3.8 Integration & System Settings (इंटीग्रेशन और सेटिंग्स)
- **Twilio Config:** Twilio Account SID, Auth Token, From Phone Number, Twilio WhatsApp Sender Number।
- **Email SMTP Config:** Mail Host, Port, Username, Password, Encryption, From Address, From Name।
- **Simulation Mode (स्थानीय परीक्षण के लिए):**
  - बिना बैलेंस या API क्रेडिट खर्च किए स्थानीय वातावरण (Local Dev Environment) में SMS, WhatsApp, और Email भेजने का सिम्युलेशन (Test Mode)।
- **Theme Preferences:** Light Mode, Dark Mode, और System Default थीम स्विचर।

### 3.9 System Maintenance & Utility Route (`/fix-server`)
- `/fix-server` यूआरएल को हिट करने पर सिस्टम स्वतः:
  - Cache Clear (`optimize:clear`, `view:clear`) करता है।
  - Pending Migrations रन करता है।
  - Reminders Re-scan करता है।
  - डिफॉल्ट WhatsApp, Email, और SMS टेम्पलेट्स स्वतः निर्मित (Seed) करता है।

---

## 4. How the System Works (सिस्टम कैसे काम करता है - आर्किटेक्चर फ्लो)

```mermaid
graph TD
    A[Client Records in Database] -->|Daily Cron 00:00 / Manual Scan| B[ScanRemindersCommand]
    B -->|Generates Pending Records| C[Reminders Table]
    C -->|Every 5 Min Cron / Manual Dispatch| D[DispatchPendingRemindersCommand]
    D -->|Dispatches Job| E[SendReminderMessageJob]
    E --> F[MessageDispatchService]
    F --> G[MessagePreparationService]
    G --> H[TemplateRenderingService - Dynamic Placeholders]
    F -->|Email Channel| I[EmailProvider - SMTP]
    F -->|SMS Channel| J[TwilioSmsProvider - Twilio API]
    F -->|WhatsApp Channel| K[WhatsAppProvider - Twilio WA API]
    I & J & K --> L[DeliveryLogs Table - Sent/Failed Audit]
```

1. **डेटा इनपुट:** उपयोगकर्ता वेब यूआई या CSV इम्पोर्ट द्वारा क्लाइंट की जानकारी (नाम, मोबाइल, ईमेल, जन्मतिथि, पॉलिसी डेट) दर्ज करता है।
2. **स्कैनिंग फनल:** `crm:scan-reminders` कमांड क्लाइंट्स की जन्मतिथि, एनिवर्सरी और प्रीमियम डेट्स को स्कैन करके आज या आने वाले 7 दिनों के इवेंट्स को `reminders` टेबल में 'pending' स्टेटस के साथ स्टोर करती है।
3. **डिस्पैच फनल:** `crm:send-reminders` पेंडिंग रिमाइंडर्स को पिक करती है और `SendReminderMessageJob` को क्यू में भेजती है।
4. **टैम्पलेट रेंडरिंग:** `MessageDispatchService` रिमाइंडर प्रकार (`birthday`, `anniversary`, `premium_due`) के अनुसार डिफॉल्ट एक्टिव टेम्पलेट उठाता है और `TemplateRenderingService` क्लाइंट के नाम, पॉलिसी नंबर आदि वेरिएबल्स को रिप्लेस कर मैसेज तैयार करता है।
5. **मल्टी-चैनल डिलीवरी:** 
   - Email के लिए `EmailProvider`
   - SMS के लिए `TwilioSmsProvider`
   - WhatsApp के लिए `WhatsAppProvider`
6. **ऑडिटिंग:** मैसेज भेजने का परिणाम (सफलता या असफलता का विवरण) `delivery_logs` टेबल में रिकॉर्ड हो जाता है और रिमाइंडर का स्टेटस `sent` या `failed` कर दिया जाता है।

---

## 5. Database Structure & Core Models (डेटाबेस मॉडल)

| Model Name | Description / Fields |
|---|---|
| **User** | सिस्टम यूज़र्स और ऑथेंटिकेशन डेटा (Name, Email, Password)। |
| **Client** | क्लाइंट्स की जानकारी (Name, Email, Phone, WhatsApp, Birthday, Anniversary, Policy Details, Group Relationships)। |
| **Group** | क्लाइंट्स के सेगमेंट्स या ग्रुप्स (Name, Description)। |
| **Reminder** | आगामी इवेंट्स और रिमाइंडर्स का ट्रैक (client_id, type, event_date, reminder_date, status, source)। |
| **MessageTemplate** | चैनलों के अनुसार मैसेज टेम्पलेट्स (name, channel, reminder_type, subject, body, is_active, is_default, provider_template_id)। |
| **DeliveryLog** | मैसेज भेजने के ऑडिट रिकॉर्ड्स (reminder_id, template_id, channel, provider, recipient, subject, body, status, failure_reason, sent_at)। |
| **Festival** | कैलेंडर में प्रदर्शित होने वाले त्यौहार और सार्वजनिक छुट्टियां (name, festival_date, category)। |
| **Setting** | डायनामिक सिस्टम सेटिंग्स और API क्रेडेंशियल्स (key, value)। |

---

## 6. Commands & Console Jobs (कमांड्स)

- `php artisan crm:scan-reminders`: आज के इवेंट्स और आने वाले 7 दिनों के प्रीमियम ड्यूज़ स्कैन करके रिमाइंडर्स टेबल में पेंडिंग रिकॉर्ड्स बनाता है।
- `php artisan crm:send-reminders`: पेंडिंग रिमाइंडर्स को क्यू में प्रोसेस करके मैसेजेस डिलीवर करता है।
- `composer dev`: Laravel Serve, Queue Listener, Pail Log Viewer, और Vite को एक साथ डेवलपमेंट मोड में चलाता है।

---

## 7. Conclusion (निष्कर्ष)
**Preshak** एक परिपक्व, उत्पादन-स्तरीय (Production-ready) स्वचालित मैसेजिंग और क्लाइंट मैनेजमेंट प्लेटफॉर्म है। यह पूरी तरह से स्केलेबल है और किसी भी व्यावसायिक प्रतिष्ठान या सलाहकार के दैनिक ग्राहक संबंधों को ऑटोमेशन द्वारा सुव्यवस्थित करता है।
