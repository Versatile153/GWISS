<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AcademicsPageSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            /* ==========================================================
             | HERO
             * ========================================================== */
            ['key' => 'hero_heading',        'label' => 'Hero Heading',              'value' => "Rigorous. Relevant. Rooted."],
            ['key' => 'hero_lead',           'label' => 'Hero Lead Paragraph',       'value' => "An intellectual hub where national standards meet international perspectives — equipping every scholar with critical thinking, analytical tools, and the technological literacy to compete on the world stage."],
            ['key' => 'hero_cta_primary',    'label' => 'Hero Primary CTA',          'value' => "Apply for Admission →"],
            ['key' => 'hero_cta_secondary',  'label' => 'Hero Secondary CTA',        'value' => "Explore Programmes"],

            /* ==========================================================
             | QUICK FACTS STRIP
             * ========================================================== */
            ['key' => 'fact_years_value',    'label' => 'Fact: Years (Value)',       'value' => "6"],
            ['key' => 'fact_years_label',    'label' => 'Fact: Years (Label)',       'value' => "Years (JSS 1 – SSS 3)"],
            ['key' => 'fact_subjects_value', 'label' => 'Fact: Subjects (Value)',    'value' => "20+"],
            ['key' => 'fact_subjects_label', 'label' => 'Fact: Subjects (Label)',    'value' => "Subjects Offered"],
            ['key' => 'fact_streams_value',  'label' => 'Fact: Streams (Value)',     'value' => "3"],
            ['key' => 'fact_streams_label',  'label' => 'Fact: Streams (Label)',     'value' => "SSS Streams"],
            ['key' => 'fact_waec_value',     'label' => 'Fact: WAEC % (Value)',      'value' => "100"],
            ['key' => 'fact_waec_label',     'label' => 'Fact: WAEC % (Label)',      'value' => "% WAEC / NECO Aligned"],

            /* ==========================================================
             | PHILOSOPHY
             * ========================================================== */
            ['key' => 'philosophy_eyebrow',  'label' => 'Philosophy Eyebrow',        'value' => "Our Academic Philosophy"],
            ['key' => 'philosophy_heading',  'label' => 'Philosophy Heading',        'value' => "An Intellectual Hub, Not Just a School."],
            ['key' => 'philosophy_body_1',   'label' => 'Philosophy Body (Para 1)',  'value' => "At God's Wisdom International Secondary School, we view ourselves as an intellectual hub. We challenge our students to transcend the ordinary by engaging with a rigorous, multifaceted academic programme."],
            ['key' => 'philosophy_body_2',   'label' => 'Philosophy Body (Para 2)',  'value' => "We are proud to offer a dynamic curriculum that seamlessly integrates national standards with the breadth of international perspectives. Whether preparing for local certification or global examinations, our students are equipped with the critical thinking skills, analytical tools, and technological literacy required to compete on the world stage."],
            ['key' => 'philosophy_body_3',   'label' => 'Philosophy Body (Para 3)',  'value' => "We believe in nurturing curious minds that do not merely memorise information but seek to understand and innovate."],
            ['key' => 'philosophy_quote',    'label' => 'Philosophy Pull-Quote',     'value' => "Academic superiority, whilst vital, is incomplete without the ballast of moral character. True success is found at the intersection of professional competence and personal virtue."],
            ['key' => 'philosophy_quote_cite','label' => 'Philosophy Quote Cite',    'value' => "— The GWISS Philosophy"],

            /* Philosophy side pills */
            ['key' => 'phil_pill_1_title',   'label' => 'Phil Pill 1 Title',         'value' => "JSS 1 – SSS 3"],
            ['key' => 'phil_pill_1_text',    'label' => 'Phil Pill 1 Text',          'value' => "Complete 6-year secondary programme"],
            ['key' => 'phil_pill_2_title',   'label' => 'Phil Pill 2 Title',         'value' => "Small Class Sizes"],
            ['key' => 'phil_pill_2_text',    'label' => 'Phil Pill 2 Text',          'value' => "Individualised attention for every learner"],
            ['key' => 'phil_pill_3_title',   'label' => 'Phil Pill 3 Title',         'value' => "Global Curriculum"],
            ['key' => 'phil_pill_3_text',    'label' => 'Phil Pill 3 Text',          'value' => "National + international perspectives"],
            ['key' => 'phil_pill_4_title',   'label' => 'Phil Pill 4 Title',         'value' => "CBT & Digital Library"],
            ['key' => 'phil_pill_4_text',    'label' => 'Phil Pill 4 Text',          'value' => "Modern tools for modern learners"],

            /* ==========================================================
             | PROGRAMMES
             * ========================================================== */
            ['key' => 'programmes_eyebrow',  'label' => 'Programmes Eyebrow',        'value' => "Our Programmes"],
            ['key' => 'programmes_heading',  'label' => 'Programmes Heading',        'value' => "Two Stages. One Journey."],
            ['key' => 'programmes_lead',     'label' => 'Programmes Lead',           'value' => "From JSS 1 to SSS 3, every scholar follows a structured pathway that builds knowledge, character, and confidence — term by term."],

            /* JSS */
            ['key' => 'jss_badge',           'label' => 'JSS Badge',                 'value' => "JSS 1 – JSS 3"],
            ['key' => 'jss_title',           'label' => 'JSS Title',                 'value' => "Junior Secondary"],
            ['key' => 'jss_intro',           'label' => 'JSS Intro',                 'value' => "A broad foundation across sciences, arts, languages, and character formation — preparing scholars for senior secondary and beyond."],
            ['key' => 'jss_subjects_heading','label' => 'JSS Subjects Heading',      'value' => "Core Subjects"],
            ['key' => 'jss_subjects_list',   'label' => 'JSS Subjects (one per line)', 'value' => "English Language & Literature-in-English\nMathematics & Basic Science\nBusiness Studies & Basic Technology\nSocial Studies & Civic Education\nIgbo Language\nChristian Religious Studies (CRS)\nComputer Studies / ICT\nCultural & Creative Arts, PHE, French"],
            ['key' => 'jss_meta_duration',   'label' => 'JSS Meta: Duration',        'value' => "3 Years"],
            ['key' => 'jss_meta_certificate','label' => 'JSS Meta: Certificate',     'value' => "BECE"],
            ['key' => 'jss_meta_classsize',  'label' => 'JSS Meta: Class Size',      'value' => "Small"],

            /* SSS */
            ['key' => 'sss_badge',           'label' => 'SSS Badge',                 'value' => "SSS 1 – SSS 3"],
            ['key' => 'sss_title',           'label' => 'SSS Title',                 'value' => "Senior Secondary"],
            ['key' => 'sss_intro',           'label' => 'SSS Intro',                 'value' => "Specialised streams that prepare scholars for WAEC, NECO, and JAMB — with expert teachers, modern labs, and CBT practice built in."],
            ['key' => 'sss_subjects_heading','label' => 'SSS Subjects Heading',      'value' => "Choose Your Stream"],
            ['key' => 'sss_subjects_list',   'label' => 'SSS Subjects (one per line)', 'value' => "Science — Physics, Chemistry, Biology, Further Maths\nArts — Literature, Government, History, CRS, Igbo\nCommercial — Accounting, Commerce, Economics\nCompulsory: English, Mathematics, Civic Education\nElectives: ICT, French, Fine Art, Music"],
            ['key' => 'sss_meta_duration',   'label' => 'SSS Meta: Duration',        'value' => "3 Years"],
            ['key' => 'sss_meta_exams',      'label' => 'SSS Meta: Exams',           'value' => "WAEC · NECO · JAMB"],
            ['key' => 'sss_meta_streams',    'label' => 'SSS Meta: Streams',         'value' => "3"],

            /* ==========================================================
             | STREAMS (SSS)
             * ========================================================== */
            ['key' => 'streams_eyebrow',     'label' => 'Streams Eyebrow',           'value' => "Senior Secondary Streams"],
            ['key' => 'streams_heading',     'label' => 'Streams Heading',           'value' => "Three Pathways. Infinite Possibilities."],
            ['key' => 'streams_lead',        'label' => 'Streams Lead',              'value' => "In SSS 1, scholars choose a stream that aligns with their strengths, interests, and university ambitions — guided by experienced faculty and career counsellors."],

            /* Science stream */
            ['key' => 'stream_sci_title',    'label' => 'Stream: Science Title',     'value' => "Science"],
            ['key' => 'stream_sci_intro',    'label' => 'Stream: Science Intro',     'value' => "For future doctors, engineers, technologists, and researchers."],
            ['key' => 'stream_sci_list',     'label' => 'Stream: Science Subjects',  'value' => "Physics\nChemistry\nBiology\nFurther Mathematics\nAgricultural Science\nComputer Science"],

            /* Arts stream */
            ['key' => 'stream_arts_title',   'label' => 'Stream: Arts Title',        'value' => "Arts / Humanities"],
            ['key' => 'stream_arts_intro',   'label' => 'Stream: Arts Intro',        'value' => "For future lawyers, journalists, diplomats, and creative leaders."],
            ['key' => 'stream_arts_list',    'label' => 'Stream: Arts Subjects',     'value' => "Literature-in-English\nGovernment\nHistory\nChristian Religious Studies\nIgbo Language\nFine Art / Music"],

            /* Commercial stream */
            ['key' => 'stream_com_title',    'label' => 'Stream: Commercial Title',  'value' => "Commercial"],
            ['key' => 'stream_com_intro',    'label' => 'Stream: Commercial Intro',  'value' => "For future accountants, economists, entrepreneurs, and business leaders."],
            ['key' => 'stream_com_list',     'label' => 'Stream: Commercial Subjects','value' => "Financial Accounting\nCommerce\nEconomics\nBusiness Studies\nOffice Practice\nMarketing"],

            /* ==========================================================
             | EXAM PREP (WAEC / NECO / JAMB)
             * ========================================================== */
            ['key' => 'exams_eyebrow',       'label' => 'Exams Eyebrow',             'value' => "Exam Preparation"],
            ['key' => 'exams_heading',       'label' => 'Exams Heading',             'value' => "Prepared for the World Stage."],
            ['key' => 'exams_intro',         'label' => 'Exams Intro',               'value' => "Whether preparing for local certification or global examinations, GWISS scholars are equipped to excel. Our exam-focused preparation covers the full Nigerian secondary exam landscape — and beyond."],

            ['key' => 'exam_waec_title',     'label' => 'Exam: WAEC Title',          'value' => "WAEC (WASSCE)"],
            ['key' => 'exam_waec_body',      'label' => 'Exam: WAEC Body',           'value' => "West African Senior School Certificate Examination — comprehensive subject coverage, past-question drilling, and mock exams from SSS 2 onwards."],

            ['key' => 'exam_neco_title',     'label' => 'Exam: NECO Title',          'value' => "NECO (SSCE)"],
            ['key' => 'exam_neco_body',      'label' => 'Exam: NECO Body',           'value' => "National Examinations Council — parallel preparation and registration support so every scholar sits both major national exams confidently."],

            ['key' => 'exam_jamb_title',     'label' => 'Exam: JAMB Title',          'value' => "JAMB (UTME) — CBT"],
            ['key' => 'exam_jamb_body',      'label' => 'Exam: JAMB Body',           'value' => "Full computer-based test practice for university admission — timed mock exams, question banks, analytics, and personalised feedback."],

            /* ==========================================================
             | CBT + DIGITAL LIBRARY
             * ========================================================== */
            ['key' => 'digital_eyebrow',     'label' => 'Digital Eyebrow',           'value' => "Modern Learning Tools"],
            ['key' => 'digital_heading',     'label' => 'Digital Heading',           'value' => "Technology in Service of Learning."],
            ['key' => 'digital_lead',        'label' => 'Digital Lead',              'value' => "Two powerful platforms — the CBT system and the Digital Library — bring world-class study resources to every GWISS scholar."],

            /* CBT */
            ['key' => 'cbt_title',           'label' => 'CBT Title',                 'value' => "Computer-Based Testing (CBT)"],
            ['key' => 'cbt_intro',           'label' => 'CBT Intro',                 'value' => "Practice timed objective exams with automatic marking, question randomisation, and detailed performance analytics — exactly like JAMB UTME."],
            ['key' => 'cbt_features',        'label' => 'CBT Features (one per line)','value' => "Online timed objective exams\nAutomatic submission & marking\nRandomised question banks\nResult history & analytics\nWAEC, NECO, JAMB practice sets"],
            ['key' => 'cbt_cta',             'label' => 'CBT CTA Label',             'value' => "Access CBT Portal →"],

            /* Digital Library */
            ['key' => 'library_title',       'label' => 'Library Title',             'value' => "Digital Library"],
            ['key' => 'library_intro',       'label' => 'Library Intro',             'value' => "Thousands of curated e-books, past questions, and study guides — accessible to every enrolled scholar, anywhere, anytime, from any device."],
            ['key' => 'library_features',    'label' => 'Library Features (one per line)', 'value' => "E-books across all subjects\nWAEC, NECO, JAMB past questions\nStudy guides & revision notes\nTeacher-uploaded resources\nSubject-specific collections"],
            ['key' => 'library_cta',         'label' => 'Library CTA Label',         'value' => "Open Digital Library →"],

            /* ==========================================================
             | DEPARTMENTS / FACULTY
             * ========================================================== */
            ['key' => 'departments_eyebrow', 'label' => 'Departments Eyebrow',       'value' => "Departments"],
            ['key' => 'departments_heading', 'label' => 'Departments Heading',       'value' => "Expert Faculty Across All Disciplines."],
            ['key' => 'departments_lead',    'label' => 'Departments Lead',          'value' => "Our faculty comprises dedicated professionals who are passionate about their craft and deeply invested in the personal development of every student."],

            ['key' => 'dept_1_title',        'label' => 'Dept 1 Title',              'value' => "Sciences"],
            ['key' => 'dept_1_sub',          'label' => 'Dept 1 Subjects',           'value' => "Physics · Chemistry · Biology · Agric"],

            ['key' => 'dept_2_title',        'label' => 'Dept 2 Title',              'value' => "Mathematics"],
            ['key' => 'dept_2_sub',          'label' => 'Dept 2 Subjects',           'value' => "Maths · Further Maths · Statistics"],

            ['key' => 'dept_3_title',        'label' => 'Dept 3 Title',              'value' => "Languages"],
            ['key' => 'dept_3_sub',          'label' => 'Dept 3 Subjects',           'value' => "English · Literature · Igbo · French"],

            ['key' => 'dept_4_title',        'label' => 'Dept 4 Title',              'value' => "Arts & Humanities"],
            ['key' => 'dept_4_sub',          'label' => 'Dept 4 Subjects',           'value' => "Government · History · CRS · Fine Art"],

            ['key' => 'dept_5_title',        'label' => 'Dept 5 Title',              'value' => "Commercial"],
            ['key' => 'dept_5_sub',          'label' => 'Dept 5 Subjects',           'value' => "Accounting · Commerce · Economics"],

            ['key' => 'dept_6_title',        'label' => 'Dept 6 Title',              'value' => "ICT & Computer"],
            ['key' => 'dept_6_sub',          'label' => 'Dept 6 Subjects',           'value' => "Computer Studies · Coding · CBT"],

            ['key' => 'dept_7_title',        'label' => 'Dept 7 Title',              'value' => "Physical & Health Ed."],
            ['key' => 'dept_7_sub',          'label' => 'Dept 7 Subjects',           'value' => "PHE · Sports · Wellbeing"],

            ['key' => 'dept_8_title',        'label' => 'Dept 8 Title',              'value' => "Creative Arts"],
            ['key' => 'dept_8_sub',          'label' => 'Dept 8 Subjects',           'value' => "Music · Drama · Visual Arts"],

            /* ==========================================================
             | ACADEMIC CALENDAR
             * ========================================================== */
            ['key' => 'calendar_eyebrow',    'label' => 'Calendar Eyebrow',          'value' => "Academic Calendar"],
            ['key' => 'calendar_heading',    'label' => 'Calendar Heading',          'value' => "Three Terms. One Purpose."],
            ['key' => 'calendar_lead',       'label' => 'Calendar Lead',             'value' => "Our academic year follows the Nigerian three-term structure — each term has its own rhythm, exams, and milestones."],

            /* First term */
            ['key' => 'term_1_title',        'label' => 'Term 1 Title',              'value' => "First Term"],
            ['key' => 'term_1_dates',        'label' => 'Term 1 Dates',              'value' => "September – December"],
            ['key' => 'term_1_intro',        'label' => 'Term 1 Intro',              'value' => "Foundation and orientation — new scholars settle in, foundational topics are covered, and the first set of continuous assessments take place."],
            ['key' => 'term_1_details',      'label' => 'Term 1 Details (one per line)', 'value' => "Resumption: Early September\nMid-Term Break: Late October\nFirst Term Exams: Late November\nVacation: Mid-December"],

            /* Second term */
            ['key' => 'term_2_title',        'label' => 'Term 2 Title',              'value' => "Second Term"],
            ['key' => 'term_2_dates',        'label' => 'Term 2 Dates',              'value' => "January – April"],
            ['key' => 'term_2_intro',        'label' => 'Term 2 Intro',              'value' => "Deepening knowledge — students tackle more complex topics, prepare for mid-year assessments, and participate in inter-house competitions."],
            ['key' => 'term_2_details',      'label' => 'Term 2 Details (one per line)', 'value' => "Resumption: Early January\nMid-Term Break: Mid-February\nSecond Term Exams: Late March\nVacation: Early April"],

            /* Third term */
            ['key' => 'term_3_title',        'label' => 'Term 3 Title',              'value' => "Third Term"],
            ['key' => 'term_3_dates',        'label' => 'Term 3 Dates',              'value' => "April – July"],
            ['key' => 'term_3_intro',        'label' => 'Term 3 Intro',              'value' => "Consolidation and promotion — the year's learning is consolidated, final exams are written, and scholars advance to the next class."],
            ['key' => 'term_3_details',      'label' => 'Term 3 Details (one per line)', 'value' => "Resumption: Late April\nMid-Term Break: Late May\nThird Term Exams: Early July\nVacation: Mid-July"],

            /* ==========================================================
             | CTA
             * ========================================================== */
            ['key' => 'cta_eyebrow',         'label' => 'CTA Eyebrow',                'value' => "Begin Your Academic Journey"],
            ['key' => 'cta_heading',         'label' => 'CTA Heading',                'value' => "Ready to Give Your Child an Unfair Advantage?"],
            ['key' => 'cta_body',            'label' => 'CTA Body',                   'value' => "Applications are open for the 2026/2027 academic session. Join a community where academic excellence and moral character walk hand in hand — from JSS 1 to SSS 3."],
            ['key' => 'cta_primary',         'label' => 'CTA Primary Label',          'value' => "Apply Now →"],
            ['key' => 'cta_secondary',       'label' => 'CTA Secondary Label',        'value' => "Learn About GWISS"],
        ];

        // Attach the page name to every row
        $rows = array_map(function ($row) {
            return array_merge(['page' => 'academics'], $row);
        }, $rows);

        DB::table('page_contents')->upsert(
            $rows,
            ['page', 'key'],
            ['label', 'value']
        );

        // Flush the cached block the front-end reads from
        Cache::forget('academics_page_content');

        $this->command->info('Academics page seeded: ' . count($rows) . ' rows.');
    }
}