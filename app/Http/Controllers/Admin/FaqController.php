<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class FaqController extends Controller
{
    /**
     * Seed the 6 default FAQs if the table exists and is empty.
     */
    public static function seedDefaults(): void
    {
        try {
            if (!Schema::hasTable('faqs') || Faq::count() > 0) {
                return;
            }

            $defaults = [
                [
                    'sr_no' => 1,
                    'question' => 'How do I select a medical tourism destination?',
                    'answer' => 'Different destinations specialize in specific treatments. Consider treatment availability, hospital accreditation, doctor expertise, costs, and travel requirements before choosing a destination.',
                ],
                [
                    'sr_no' => 2,
                    'question' => 'How do I plan medical tourism travel?',
                    'answer' => 'Start by identifying your treatment requirements and consulting qualified healthcare professionals. Next, arrange medical appointments, travel documents, accommodation, transportation, and follow-up care. Our team can help coordinate your journey.',
                ],
                [
                    'sr_no' => 3,
                    'question' => 'Which treatments is India known for?',
                    'answer' => 'India offers a wide range of medical services, including cardiac care, orthopaedics, oncology, organ transplantation, dental care, and other specialized treatments. Suitability depends on individual medical needs and professional advice.',
                ],
                [
                    'sr_no' => 4,
                    'question' => 'Which Indian cities offer international flights?',
                    'answer' => 'Major Indian cities such as Mumbai, Delhi, and Bengaluru have international air connections. Flight availability depends on your departure city, airline, and travel dates.',
                ],
                [
                    'sr_no' => 5,
                    'question' => 'Who travels to India for medical tourism?',
                    'answer' => 'Patients from various countries travel to India for medical consultations and treatments. International patients and Non-Resident Indians may consider India based on treatment needs, accessibility, and personal circumstances.',
                ],
                [
                    'sr_no' => 6,
                    'question' => 'How do I choose a doctor in India?',
                    'answer' => "Review the doctor's qualifications, relevant specialization, experience, hospital affiliations, and professional registration. Discuss your medical history, treatment options, risks, expected outcomes, and recovery plan before making a decision.",
                ],
            ];

            foreach ($defaults as $item) {
                Faq::create($item + ['is_active' => true]);
            }
        } catch (\Throwable $e) {
            // Silently ignore if database is unavailable
        }
    }

    public function index()
    {
        self::seedDefaults();
        $faqs = Faq::orderBy('sr_no', 'asc')->orderBy('id', 'asc')->get();

        return view('admin.faqs.index', compact('faqs'));
    }

    public function create()
    {
        self::seedDefaults();
        $nextSrNo = (Faq::max('sr_no') ?? 0) + 1;

        return view('admin.faqs.create', compact('nextSrNo'));
    }

    public function store(Request $request)
    {
        self::seedDefaults();

        $request->validate([
            'sr_no' => 'nullable|integer|min:1',
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
        ]);

        Faq::create([
            'sr_no' => $request->input('sr_no') ?: ((Faq::max('sr_no') ?? 0) + 1),
            'question' => $request->question,
            'answer' => $request->answer,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.faqs.index')
            ->with('success', 'FAQ added successfully.');
    }

    public function show(Faq $faq)
    {
        return redirect()->route('admin.faqs.index');
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.edit', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $request->validate([
            'sr_no' => 'nullable|integer|min:1',
            'question' => 'required|string|max:500',
            'answer' => 'required|string',
        ]);

        $faq->update([
            'sr_no' => $request->input('sr_no', $faq->sr_no),
            'question' => $request->question,
            'answer' => $request->answer,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.faqs.index')
            ->with('success', 'FAQ updated successfully.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()->route('admin.faqs.index')
            ->with('success', 'FAQ deleted successfully.');
    }
}
