<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Faq;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $generalFaqs = Faq::query()
            ->where('is_active', true)
            ->orderBy('display_order')
            ->get(['question', 'answer']);

        $faqGroups = Service::published()
            ->orderBy('display_order')
            ->get()
            ->map(function (Service $service): ?array {
                $faqs = collect($service->faqs ?? [])
                    ->filter(fn (mixed $faq): bool => is_array($faq) && filled($faq['question'] ?? null) && filled($faq['answer'] ?? null))
                    ->values();

                return $faqs->isNotEmpty()
                    ? ['service' => $service, 'faqs' => $faqs]
                    : null;
            })
            ->filter()
            ->values();

        if ($generalFaqs->isNotEmpty()) {
            $faqGroups->prepend(['service' => null, 'faqs' => $generalFaqs]);
        }

        if ($faqGroups->isEmpty()) {
            $faqGroups = collect([[
                'service' => null,
                'faqs' => collect([
                    ['question' => 'How can I book an appointment?', 'answer' => 'You can call our reception team or use the appointment button in the website header.'],
                    ['question' => 'Do you accept emergency patients?', 'answer' => 'Yes. Our emergency and pharmacy services are available for urgent care needs.'],
                    ['question' => 'What should I bring to my appointment?', 'answer' => 'Please bring any previous medical reports, prescriptions, identification and your insurance details if applicable.'],
                ]),
            ]]);
        }

        $schemaData = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqGroups->flatMap(fn (array $group) => $group['faqs'])
                ->map(fn ($faq) => [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($faq['answer'])],
                ])->values()->all(),
        ];

        return view('faqs.index', compact('faqGroups', 'schemaData'));
    }
}
