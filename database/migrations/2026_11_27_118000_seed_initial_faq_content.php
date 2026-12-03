<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        foreach ([
            [
                'question' => 'How can I book an appointment?',
                'answer' => 'You can book an appointment by calling our reception team or by using the Get Appointment button on the website. Please share the patient name, phone number, preferred department, and preferred date.',
                'category' => 'Appointments',
                'display_order' => 1,
            ],
            [
                'question' => 'Can I visit without an appointment?',
                'answer' => 'Walk-in consultations are accepted when slots are available. Booking ahead is recommended so our reception team can help reduce your waiting time.',
                'category' => 'Appointments',
                'display_order' => 2,
            ],
            [
                'question' => 'What should I bring to my appointment?',
                'answer' => 'Please bring your previous medical reports, prescriptions, test results, identification, and any insurance or referral documents that apply to your visit.',
                'category' => 'Appointments',
                'display_order' => 3,
            ],
            [
                'question' => 'Do you provide emergency services?',
                'answer' => 'For urgent medical concerns, please contact our reception or visit the clinic directly. If there is a life-threatening emergency, contact your local emergency service immediately.',
                'category' => 'Emergency care',
                'display_order' => 4,
            ],
            [
                'question' => 'Which specialist services are available?',
                'answer' => 'Our services include gynecology and obstetrics, general medicine, pediatrics, orthopedics, diagnostic support, and other outpatient care. Visit the Services page for the latest departments and details.',
                'category' => 'Services',
                'display_order' => 5,
            ],
            [
                'question' => 'How do I prepare for a diagnostic test?',
                'answer' => 'Preparation depends on the test. Our reception or clinical team will explain any fasting, medication, water-intake, or document requirements before your appointment.',
                'category' => 'Diagnostics',
                'display_order' => 6,
            ],
            [
                'question' => 'How can I contact the clinic?',
                'answer' => 'You can call the clinic reception, email us, or use the contact details shown in the website header and footer. Our team will guide you to the appropriate department.',
                'category' => 'General',
                'display_order' => 7,
            ],
        ] as $faq) {
            DB::table('faqs')->updateOrInsert(
                ['question' => $faq['question']],
                [...$faq, 'is_active' => true, 'updated_at' => $now, 'created_at' => $now],
            );
        }
    }

    public function down(): void
    {
        DB::table('faqs')->whereIn('question', [
            'How can I book an appointment?',
            'Can I visit without an appointment?',
            'What should I bring to my appointment?',
            'Do you provide emergency services?',
            'Which specialist services are available?',
            'How do I prepare for a diagnostic test?',
            'How can I contact the clinic?',
        ])->delete();
    }
};
