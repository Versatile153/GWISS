<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AdmissionsPageSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            /* ==========================================================
             | HERO
             * ========================================================== */
            ['key' => 'hero_status',          'label' => 'Hero Status Badge',        'value' => "2026 / 2027 Applications Now Open"],
            ['key' => 'hero_heading',         'label' => 'Hero Heading',             'value' => "Begin Your Journey at GWISS."],
            ['key' => 'hero_lead',            'label' => 'Hero Lead Paragraph',      'value' => "Five simple steps from application to enrolment. We can't wait to welcome you and your child into the GWISS family — where academic excellence and moral character walk hand in hand."],
            ['key' => 'hero_cta_primary',     'label' => 'Hero Primary CTA',         'value' => "Start Application →"],
            ['key' => 'hero_cta_secondary',   'label' => 'Hero Secondary CTA',       'value' => "See Requirements"],

            /* ==========================================================
             | QUICK FACTS STRIP
             * ========================================================== */
            ['key' => 'fact_session_value',   'label' => 'Fact: Session Opens (Value)',  'value' => "2026"],
            ['key' => 'fact_session_label',   'label' => 'Fact: Session Opens (Label)',  'value' => "Session Opens"],
            ['key' => 'fact_steps_value',     'label' => 'Fact: Steps (Value)',          'value' => "5"],
            ['key' => 'fact_steps_label',     'label' => 'Fact: Steps (Label)',          'value' => "Simple Steps"],
            ['key' => 'fact_response_value',  'label' => 'Fact: Response (Value)',       'value' => "48h"],
            ['key' => 'fact_response_label',  'label' => 'Fact: Response (Label)',       'value' => "Response Time"],
            ['key' => 'fact_online_value',    'label' => 'Fact: Online % (Value)',       'value' => "100"],
            ['key' => 'fact_online_label',    'label' => 'Fact: Online % (Label)',       'value' => "% Online Process"],

            /* ==========================================================
             | PROCESS
             * ========================================================== */
            ['key' => 'process_eyebrow',      'label' => 'Process Eyebrow',          'value' => "How It Works"],
            ['key' => 'process_heading',      'label' => 'Process Heading',          'value' => "Five Steps to Enrolment."],
            ['key' => 'process_lead',         'label' => 'Process Lead',             'value' => "Transparent, structured, and stress-free — our admissions process gives every family a clear path from enquiry to enrolment."],
            ['key' => 'process_step_1_title', 'label' => 'Step 1 Title',             'value' => "Apply Online"],
            ['key' => 'process_step_1_body',  'label' => 'Step 1 Body',              'value' => "Complete the application form below in under 10 minutes."],
            ['key' => 'process_step_2_title', 'label' => 'Step 2 Title',             'value' => "Entrance Exam"],
            ['key' => 'process_step_2_body',  'label' => 'Step 2 Body',              'value' => "Sit the GWISS entrance exam (CBT or written, as scheduled)."],
            ['key' => 'process_step_3_title', 'label' => 'Step 3 Title',             'value' => "Interview"],
            ['key' => 'process_step_3_body',  'label' => 'Step 3 Body',              'value' => "A short conversation with the child and parent/guardian."],
            ['key' => 'process_step_4_title', 'label' => 'Step 4 Title',             'value' => "Offer Letter"],
            ['key' => 'process_step_4_body',  'label' => 'Step 4 Body',              'value' => "Successful candidates receive an admission letter within days."],
            ['key' => 'process_step_5_title', 'label' => 'Step 5 Title',             'value' => "Enrol"],
            ['key' => 'process_step_5_body',  'label' => 'Step 5 Body',              'value' => "Pay fees, complete registration, and resume for the new term."],

            /* ==========================================================
             | REQUIREMENTS
             * ========================================================== */
            ['key' => 'req_eyebrow',          'label' => 'Requirements Eyebrow',     'value' => "What You'll Need"],
            ['key' => 'req_heading',          'label' => 'Requirements Heading',     'value' => "Requirements & Eligibility."],
            ['key' => 'req_lead',             'label' => 'Requirements Lead',        'value' => "Please review both the eligibility criteria and the required documents before applying. Everything can be uploaded online."],
            ['key' => 'req_eligibility_title','label' => 'Eligibility Title',        'value' => "Eligibility Criteria"],
            ['key' => 'req_eligibility_sub',  'label' => 'Eligibility Subtitle',     'value' => "Who can apply for admission into GWISS?"],
            ['key' => 'req_eligibility_list', 'label' => 'Eligibility Items (one per line)', 'value' => "JSS 1: Completed Primary 6 / passed common entrance\nJSS 2 – 3: Transfer candidates with valid school records\nSSS 1: Completed JSS 3 / passed BECE or equivalent\nAge: Minimum 10 years by September of entry year\nCharacter: Good conduct record from previous school\nBoarding: Open to all eligible candidates (recommended)"],
            ['key' => 'req_docs_title',       'label' => 'Documents Title',          'value' => "Required Documents"],
            ['key' => 'req_docs_sub',         'label' => 'Documents Subtitle',       'value' => "Have these ready to upload with your application."],
            ['key' => 'req_docs_list',        'label' => 'Documents Items (one per line)', 'value' => "Birth certificate / age declaration\nRecent passport photograph (white background)\nPrimary 6 result or last term report card\nTransfer certificate (for transfer candidates)\nParent / guardian valid ID\nProof of address (utility bill or similar)"],

            /* ==========================================================
             | FEES
             * ========================================================== */
            ['key' => 'fees_eyebrow',         'label' => 'Fees Eyebrow',             'value' => "School Fees"],
            ['key' => 'fees_heading',         'label' => 'Fees Heading',             'value' => "Transparent, All-Inclusive Pricing."],
            ['key' => 'fees_lead',            'label' => 'Fees Lead',                'value' => "No hidden fees. Every package below includes tuition, textbooks, meals, and boarding. Other one-time fees may apply."],
            ['key' => 'fees_note',            'label' => 'Fees Footnote',            'value' => "All fees quoted are per term. Annual payment discounts available on request. Contact the Bursar's office for the full fee schedule."],

            /* Day Student */
            ['key' => 'fee_day_title',        'label' => 'Day Title',                'value' => "Day Student"],
            ['key' => 'fee_day_desc',         'label' => 'Day Description',          'value' => "For families living within easy commute to Ozubulu."],
            ['key' => 'fee_day_price',        'label' => 'Day Price (₦___ placeholder)', 'value' => "₦___"],
            ['key' => 'fee_day_per',          'label' => 'Day Period Label',         'value' => "Per Term"],
            ['key' => 'fee_day_features',     'label' => 'Day Features (one per line)', 'value' => "Full tuition\nTextbooks & materials\nSchool lunch\nAccess to digital library\nSports & clubs"],
            ['key' => 'fee_day_note',         'label' => 'Day Note',                 'value' => "Excludes uniform, transport, and one-time registration."],

            /* Boarding — Full */
            ['key' => 'fee_full_tag',         'label' => 'Full Tag',                 'value' => "Most Popular"],
            ['key' => 'fee_full_title',       'label' => 'Full Title',               'value' => "Boarding — Full"],
            ['key' => 'fee_full_desc',        'label' => 'Full Description',         'value' => "The complete GWISS experience, Monday to Friday."],
            ['key' => 'fee_full_price',       'label' => 'Full Price',               'value' => "₦___"],
            ['key' => 'fee_full_per',         'label' => 'Full Period Label',        'value' => "Per Term"],
            ['key' => 'fee_full_features',    'label' => 'Full Features (one per line)', 'value' => "Full tuition\nTextbooks & materials\nAll meals & snacks\nComfortable dormitory\n24/7 pastoral care\nLaundry & housekeeping\nAll boarding activities"],
            ['key' => 'fee_full_note',        'label' => 'Full Note',                'value' => "Excludes uniform and one-time registration."],

            /* Boarding — Weekly */
            ['key' => 'fee_weekly_title',     'label' => 'Weekly Title',             'value' => "Boarding — Weekly"],
            ['key' => 'fee_weekly_desc',      'label' => 'Weekly Description',       'value' => "For families who want the boarding experience on a weekly basis."],
            ['key' => 'fee_weekly_price',     'label' => 'Weekly Price',             'value' => "₦___"],
            ['key' => 'fee_weekly_per',       'label' => 'Weekly Period Label',      'value' => "Per Term"],
            ['key' => 'fee_weekly_features',  'label' => 'Weekly Features (one per line)', 'value' => "Full tuition\nTextbooks & materials\nWeekday meals & snacks\nWeekday dormitory access\nAll academic facilities"],
            ['key' => 'fee_weekly_note',      'label' => 'Weekly Note',              'value' => "Weekend meals & boarding not included."],

            /* ==========================================================
             | ENTRANCE EXAM
             * ========================================================== */
            ['key' => 'exam_eyebrow',         'label' => 'Exam Eyebrow',             'value' => "Entrance Examination"],
            ['key' => 'exam_heading',         'label' => 'Exam Heading',             'value' => "What to Expect on Exam Day."],
            ['key' => 'exam_intro',           'label' => 'Exam Intro',               'value' => "The GWISS entrance exam is designed to assess foundational competencies in English, Mathematics, and general reasoning — not to trip candidates up, but to place them correctly."],
            ['key' => 'exam_card_1_title',    'label' => 'Exam Card 1 Title',        'value' => "Subjects"],
            ['key' => 'exam_card_1_body',     'label' => 'Exam Card 1 Body',         'value' => "English, Mathematics, General Knowledge, Verbal Reasoning"],
            ['key' => 'exam_card_2_title',    'label' => 'Exam Card 2 Title',        'value' => "Duration"],
            ['key' => 'exam_card_2_body',     'label' => 'Exam Card 2 Body',         'value' => "Approximately 90 minutes — CBT or written, as scheduled"],
            ['key' => 'exam_card_3_title',    'label' => 'Exam Card 3 Title',        'value' => "Scheduled Saturdays"],
            ['key' => 'exam_card_3_body',     'label' => 'Exam Card 3 Body',         'value' => "Held at the school ICT centre. Exact dates confirmed by SMS/email."],
            ['key' => 'exam_card_4_title',    'label' => 'Exam Card 4 Title',        'value' => "Results"],
            ['key' => 'exam_card_4_body',     'label' => 'Exam Card 4 Body',         'value' => "Sent within 5 working days. Successful candidates receive an offer letter."],

            /* ==========================================================
             | FAQ
             * ========================================================== */
            ['key' => 'faq_eyebrow',          'label' => 'FAQ Eyebrow',              'value' => "Frequently Asked"],
            ['key' => 'faq_heading',          'label' => 'FAQ Heading',              'value' => "Answers to Common Questions."],
            ['key' => 'faq_lead',             'label' => 'FAQ Lead',                 'value' => "If your question isn't answered here, reach us on WhatsApp or through the contact form — we're here to help."],

            ['key' => 'faq_1_q',              'label' => 'FAQ 1 Question',           'value' => "When does the 2026/2027 admission process open?"],
            ['key' => 'faq_1_a',              'label' => 'FAQ 1 Answer',             'value' => "Applications are currently open for the 2026/2027 academic session. Entrance exams are held on scheduled Saturdays. We encourage families to apply early, as spaces fill quickly."],
            ['key' => 'faq_2_q',              'label' => 'FAQ 2 Question',           'value' => "Is GWISS a full boarding school?"],
            ['key' => 'faq_2_a',              'label' => 'FAQ 2 Answer',             'value' => "Yes — GWISS is a full boarding school. Our boarding facilities are designed as a 'home away from home' with resident house parents, structured study, nutritious meals, and 24/7 pastoral care. Day and weekly boarding options are available for families who prefer them."],
            ['key' => 'faq_3_q',              'label' => 'FAQ 3 Question',           'value' => "What curriculum does GWISS follow?"],
            ['key' => 'faq_3_a',              'label' => 'FAQ 3 Answer',             'value' => "Our curriculum integrates national standards (WAEC, NECO, JAMB aligned) with the breadth of international perspectives. We offer Junior Secondary (JSS 1–3) and Senior Secondary (SSS 1–3) streams in Science, Arts, and Commercial."],
            ['key' => 'faq_4_q',              'label' => 'FAQ 4 Question',           'value' => "Can my child transfer mid-year?"],
            ['key' => 'faq_4_a',              'label' => 'FAQ 4 Answer',             'value' => "In principle, yes — transfer candidates are welcome at JSS 2–3. However, mid-year transfers are only accepted on a case-by-case basis depending on space, academic fit, and the child's continuity. Please contact the Admissions Office to discuss."],
            ['key' => 'faq_5_q',              'label' => 'FAQ 5 Question',           'value' => "What happens after I submit the application form?"],
            ['key' => 'faq_5_a',              'label' => 'FAQ 5 Answer',             'value' => "You will receive an acknowledgment within 48 hours. Within a week, our Admissions team will contact you to schedule an entrance exam date. After the exam and interview, successful candidates will receive an offer letter. Full enrolment involves paying the acceptance fee and completing registration."],

            /* ==========================================================
             | APPLICATION SECTION HEADINGS + SUMMARY
             * ========================================================== */
            ['key' => 'apply_eyebrow',        'label' => 'Apply Eyebrow',            'value' => "Begin Your Application"],
            ['key' => 'apply_heading',        'label' => 'Apply Heading',            'value' => "Apply Online — Takes About 10 Minutes."],
            ['key' => 'apply_lead',           'label' => 'Apply Lead',               'value' => "Five short steps. No account needed. You'll receive a reference number and email confirmation immediately after submitting."],

            /* Step labels in the rail */
            ['key' => 'step_label_1',         'label' => 'Step Rail Label 1',        'value' => "Family"],
            ['key' => 'step_label_2',         'label' => 'Step Rail Label 2',        'value' => "Scholar"],
            ['key' => 'step_label_3',         'label' => 'Step Rail Label 3',        'value' => "Academic"],
            ['key' => 'step_label_4',         'label' => 'Step Rail Label 4',        'value' => "Documents"],
            ['key' => 'step_label_5',         'label' => 'Step Rail Label 5',        'value' => "Confirm"],

            /* Live receipt sidebar */
            ['key' => 'receipt_title',        'label' => 'Receipt Title',            'value' => "Application Summary"],
            ['key' => 'receipt_subtitle',     'label' => 'Receipt Subtitle',         'value' => "Live · Updates as you type"],
            ['key' => 'receipt_ref_label',    'label' => 'Receipt Ref Label',        'value' => "Draft Reference"],
            ['key' => 'receipt_fee_label',    'label' => 'Receipt Fee Label',        'value' => "Application Fee"],
            ['key' => 'receipt_fee_value',    'label' => 'Receipt Fee Value',        'value' => "₦5,000"],
            ['key' => 'receipt_foot',         'label' => 'Receipt Footer',           'value' => "The application fee is paid after submission, on the confirmation email. Your draft is not saved until you click Submit."],

            /* ==========================================================
             | SUCCESS STATE
             * ========================================================== */
            ['key' => 'success_heading',      'label' => 'Success Heading',          'value' => "Application Received."],
            ['key' => 'success_lead',         'label' => 'Success Lead (use {name} token)', 'value' => "Thank you, {name}'s family. Your application has been recorded and our admissions team will be in touch within 48 hours."],
            ['key' => 'success_ref_label',    'label' => 'Success Ref Label',        'value' => "Your Reference Number"],
            ['key' => 'success_ref_copy',     'label' => 'Success Copy Button',      'value' => "Copy 📋"],
            ['key' => 'success_next_heading', 'label' => 'Success Next Heading',     'value' => "What happens next?"],
            ['key' => 'success_next_list',    'label' => 'Success Next Items (one per line, use {email})', 'value' => "Check your inbox — we've sent a confirmation email to {email}\nWithin 48 hours — admissions team reviews your application\nWithin 5 working days — we schedule the entrance exam\nAfter the exam — a decision is sent to your email"],
            ['key' => 'success_cta_primary',  'label' => 'Success Primary CTA',      'value' => "Back to Home"],
            ['key' => 'success_cta_secondary','label' => 'Success Secondary CTA',    'value' => "Contact Admissions"],
            ['key' => 'success_note',         'label' => 'Success Footer Note',      'value' => "Didn't receive the email? Check your spam folder, or contact us with your reference number."],

            /* ==========================================================
             | FINAL CTA
             * ========================================================== */
            ['key' => 'cta_eyebrow',          'label' => 'CTA Eyebrow',              'value' => "Need Help?"],
            ['key' => 'cta_heading',          'label' => 'CTA Heading',              'value' => "Have Questions About Admissions?"],
            ['key' => 'cta_body',             'label' => 'CTA Body',                 'value' => "Our Admissions Office is here to walk you through every step of the journey. Reach out any time — we'd love to hear from you."],
            ['key' => 'cta_primary',          'label' => 'CTA Primary Label',        'value' => "Contact Admissions →"],
            ['key' => 'cta_secondary',        'label' => 'CTA Secondary Label',      'value' => "Explore Academics"],
        ];

        $rows = array_map(function ($row) {
            return array_merge(['page' => 'admissions'], $row);
        }, $rows);

        DB::table('page_contents')->upsert(
            $rows,
            ['page', 'key'],
            ['label', 'value']
        );

        Cache::forget('admissions_page_content');

        $this->command->info('Admissions page seeded: ' . count($rows) . ' rows.');
    }
}