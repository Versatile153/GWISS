<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PageContentSeeder extends Seeder
{
    public function run(): void
    {
        $rows = $this->aboutRows();

        DB::table('page_contents')->upsert(
            $rows,
            ['page', 'key'],
            ['label', 'value']
        );
    }

    private function aboutRows(): array
    {
        return [
            /* ---------------------------------------------------
             | HERO
             * -------------------------------------------------- */
            ['page' => 'about', 'key' => 'hero_heading',       'label' => 'Hero Heading',              'value' => "Where Academic Ambition Meets Moral Formation."],
            ['page' => 'about', 'key' => 'hero_lead',          'label' => 'Hero Lead Paragraph',       'value' => "Welcome to God's Wisdom International Secondary School, Ozubulu — a premier institution raising a generation of leaders who are as intellectually formidable as they are ethically grounded."],
            ['page' => 'about', 'key' => 'hero_motto',         'label' => 'Hero Motto',                'value' => "In God We Trust"],
            ['page' => 'about', 'key' => 'hero_cta_primary',   'label' => 'Hero Primary CTA',          'value' => "Apply for Admission →"],
            ['page' => 'about', 'key' => 'hero_cta_secondary', 'label' => 'Hero Secondary CTA',        'value' => "Discover Our Story"],

            /* ---------------------------------------------------
             | NUMBERS STRIP
             * -------------------------------------------------- */
            ['page' => 'about', 'key' => 'stat_years',         'label' => 'Stat: Years of Legacy',     'value' => "30"],
            ['page' => 'about', 'key' => 'stat_values',        'label' => 'Stat: Core Values',         'value' => "5"],
            ['page' => 'about', 'key' => 'stat_faith',         'label' => 'Stat: % Faith-Driven',      'value' => "100"],
            ['page' => 'about', 'key' => 'stat_inaugurated',   'label' => 'Stat: Year Inaugurated',    'value' => "2026"],

            /* ---------------------------------------------------
             | WELCOME
             * -------------------------------------------------- */
            ['page' => 'about', 'key' => 'welcome_eyebrow',    'label' => 'Welcome Eyebrow',           'value' => "Welcome to GWISS"],
            ['page' => 'about', 'key' => 'welcome_heading',    'label' => 'Welcome Heading',           'value' => "An Intellectual Hub, Rooted in Character."],
            ['page' => 'about', 'key' => 'welcome_body_1',     'label' => 'Welcome Body (Para 1)',     'value' => "Welcome to God's Wisdom International Secondary School, Ozubulu — a premier institution where academic ambition meets profound moral formation. Born from a divine mandate to cultivate a generation of leaders who are as intellectually formidable as they are ethically grounded, we stand as a beacon of educational excellence in the heart of Eziora Enugwu, Ozubulu, Ekwusigo L.G.A., Anambra State."],
            ['page' => 'about', 'key' => 'welcome_body_2',     'label' => 'Welcome Body (Para 2)',     'value' => "In God's Wisdom, we view ourselves as an intellectual hub. We challenge our students to transcend the ordinary by engaging with a rigorous, multifaceted academic programme. We are proud to offer a dynamic curriculum that seamlessly integrates national standards with the breadth of international perspectives."],
            ['page' => 'about', 'key' => 'welcome_body_3',     'label' => 'Welcome Body (Para 3)',     'value' => "Whether preparing for local certification or global examinations, our students are equipped with the critical thinking skills, analytical tools, and technological literacy required to compete on the world stage. We believe in nurturing curious minds that do not merely memorise information but seek to understand and innovate."],
            ['page' => 'about', 'key' => 'welcome_quote',      'label' => 'Welcome Pull-Quote',        'value' => "Academic superiority, whilst vital, is incomplete without the ballast of moral character. True success is found at the intersection of professional competence and personal virtue."],
            ['page' => 'about', 'key' => 'welcome_quote_cite', 'label' => 'Welcome Quote Attribution', 'value' => "— The GWISS Philosophy"],

            /* ---------------------------------------------------
             | WELCOME SIDE PILLS
             * -------------------------------------------------- */
            ['page' => 'about', 'key' => 'pill_boarding_title', 'label' => 'Pill: Boarding Title',     'value' => "Full Boarding School"],
            ['page' => 'about', 'key' => 'pill_boarding_text',  'label' => 'Pill: Boarding Text',      'value' => "A 'home away from home' with 24/7 pastoral care"],
            ['page' => 'about', 'key' => 'pill_global_title',   'label' => 'Pill: Global Title',       'value' => "Global Curriculum"],
            ['page' => 'about', 'key' => 'pill_global_text',    'label' => 'Pill: Global Text',        'value' => "National standards + international perspectives"],
            ['page' => 'about', 'key' => 'pill_christian_title','label' => 'Pill: Christian Title',    'value' => "Christian Foundation"],
            ['page' => 'about', 'key' => 'pill_christian_text', 'label' => 'Pill: Christian Text',     'value' => "Integrity, diligence, compassion woven into daily life"],
            ['page' => 'about', 'key' => 'pill_class_title',    'label' => 'Pill: Class Size Title',   'value' => "Small Class Sizes"],
            ['page' => 'about', 'key' => 'pill_class_text',     'label' => 'Pill: Class Size Text',    'value' => "Individualised attention — every learner is seen"],

            /* ---------------------------------------------------
             | FOUR PILLARS
             * -------------------------------------------------- */
            ['page' => 'about', 'key' => 'pillars_eyebrow',     'label' => 'Pillars Eyebrow',          'value' => "What Sets Us Apart"],
            ['page' => 'about', 'key' => 'pillars_heading',     'label' => 'Pillars Heading',          'value' => "The Four Pillars of GWISS"],
            ['page' => 'about', 'key' => 'pillars_lead',        'label' => 'Pillars Lead',             'value' => "Everything we do rests on four foundational commitments — to the mind, the character, the community, and the future."],

            ['page' => 'about', 'key' => 'pillar_1_title',      'label' => 'Pillar 1 Title',           'value' => "Holistic Boarding Experience"],
            ['page' => 'about', 'key' => 'pillar_1_body',       'label' => 'Pillar 1 Body',            'value' => "God's Wisdom is a full boarding school — a choice rooted in our belief that the most transformative learning occurs in an immersive, structured environment. By living, learning, and growing together, our students cultivate lifelong friendships, develop independence, and thrive within a community that prioritises safety, discipline, and mutual respect."],

            ['page' => 'about', 'key' => 'pillar_2_title',      'label' => 'Pillar 2 Title',           'value' => "An Intellectual Hub"],
            ['page' => 'about', 'key' => 'pillar_2_body',       'label' => 'Pillar 2 Body',            'value' => "We challenge our students to transcend the ordinary by engaging with a rigorous, multifaceted academic programme. Our dynamic curriculum seamlessly integrates national standards with the breadth of international perspectives — equipping students with critical thinking, analytical tools, and technological literacy for the world stage."],

            ['page' => 'about', 'key' => 'pillar_3_title',      'label' => 'Pillar 3 Title',           'value' => "Character & Moral Rectitude"],
            ['page' => 'about', 'key' => 'pillar_3_body',       'label' => 'Pillar 3 Body',            'value' => "Academic superiority, whilst vital, is incomplete without the ballast of moral character. Built on a foundation of Christian values, our school weaves integrity, diligence, and compassion into the very fabric of daily life — producing young men and women who stand for truth, lead with humility, and serve with distinction."],

            ['page' => 'about', 'key' => 'pillar_4_title',      'label' => 'Pillar 4 Title',           'value' => "Our Commitment"],
            ['page' => 'about', 'key' => 'pillar_4_body',       'label' => 'Pillar 4 Body',            'value' => "Our faculty comprises dedicated professionals who are passionate about their craft and deeply invested in the personal development of every student. Through small class sizes and individualised attention, we ensure that every learner is seen, heard, and challenged to reach their fullest potential."],

            /* ---------------------------------------------------
             | MISSION / VISION / MOTTO
             * -------------------------------------------------- */
            ['page' => 'about', 'key' => 'mvv_eyebrow',         'label' => 'MVV Eyebrow',              'value' => "Our Compass"],
            ['page' => 'about', 'key' => 'mvv_heading',         'label' => 'MVV Heading',              'value' => "Mission, Vision & Motto"],
            ['page' => 'about', 'key' => 'mvv_lead',            'label' => 'MVV Lead',                 'value' => "The three anchors that guide every decision, every lesson, and every life at GWISS."],

            ['page' => 'about', 'key' => 'mission_title',       'label' => 'Mission Title',            'value' => "Our Mission"],
            ['page' => 'about', 'key' => 'mission_body',        'label' => 'Mission Body',             'value' => "To ignite national and global impact by forging disciplined and ethical scholars through the fear of God, high quality, and sound education."],
            ['page' => 'about', 'key' => 'mission_verse',       'label' => 'Mission Verse',            'value' => "\"The fear of the LORD is the beginning of wisdom.\" — Proverbs 9:10"],

            ['page' => 'about', 'key' => 'vision_title',        'label' => 'Vision Title',             'value' => "Our Vision"],
            ['page' => 'about', 'key' => 'vision_body',         'label' => 'Vision Body',              'value' => "To nurture visionary leaders of hope — equipped with academic excellence, moral rectitude and global competence."],
            ['page' => 'about', 'key' => 'vision_verse',        'label' => 'Vision Verse',             'value' => "Raising scholars who lead with wisdom, serve with humility."],

            ['page' => 'about', 'key' => 'motto_title',         'label' => 'Motto Title',              'value' => "Our Motto"],
            ['page' => 'about', 'key' => 'motto_body',          'label' => 'Motto Body',               'value' => "\"In God We Trust\" — the confession that anchors our faith, our scholarship, and our service to the world."],
            ['page' => 'about', 'key' => 'motto_verse',         'label' => 'Motto Verse',              'value' => "\"Trust in the LORD with all your heart.\" — Proverbs 3:5"],

            /* ---------------------------------------------------
             | FIVE CORE VALUES
             * -------------------------------------------------- */
            ['page' => 'about', 'key' => 'values_eyebrow',      'label' => 'Values Eyebrow',           'value' => "What We Stand For"],
            ['page' => 'about', 'key' => 'values_heading',      'label' => 'Values Heading',           'value' => "Our Five Core Values"],
            ['page' => 'about', 'key' => 'values_lead',         'label' => 'Values Lead',              'value' => "Excellence · Integrity · Discipline · Leadership · Global Citizenship"],

            ['page' => 'about', 'key' => 'value_1_title',       'label' => 'Value 1 Title',            'value' => "Excellence"],
            ['page' => 'about', 'key' => 'value_1_body',        'label' => 'Value 1 Body',             'value' => "Pursuing the highest standards in learning, innovation and personal growth."],

            ['page' => 'about', 'key' => 'value_2_title',       'label' => 'Value 2 Title',            'value' => "Integrity"],
            ['page' => 'about', 'key' => 'value_2_body',        'label' => 'Value 2 Body',             'value' => "Upholding honesty, accountability and moral courage in all endeavours."],

            ['page' => 'about', 'key' => 'value_3_title',       'label' => 'Value 3 Title',            'value' => "Discipline"],
            ['page' => 'about', 'key' => 'value_3_body',        'label' => 'Value 3 Body',             'value' => "Cultivating self-mastery, resilience and a commitment to continuous improvement."],

            ['page' => 'about', 'key' => 'value_4_title',       'label' => 'Value 4 Title',            'value' => "Leadership"],
            ['page' => 'about', 'key' => 'value_4_body',        'label' => 'Value 4 Body',             'value' => "Inspiring service, vision and responsibility in a dynamic world."],

            ['page' => 'about', 'key' => 'value_5_title',       'label' => 'Value 5 Title',            'value' => "Global Citizenship"],
            ['page' => 'about', 'key' => 'value_5_body',        'label' => 'Value 5 Body',             'value' => "Embracing diversity, cultural awareness and sustainable impact."],

            /* ---------------------------------------------------
             | ANTHEM & PLEDGE
             * -------------------------------------------------- */
            ['page' => 'about', 'key' => 'anthem_heading',      'label' => 'Anthem Heading',           'value' => "School Anthem"],
            ['page' => 'about', 'key' => 'anthem_verse_1',      'label' => 'Anthem Verse 1',           'value' => "On this hallowed grounds, where knowledge blooms,\nGod's Wisdom shines dispelling glooms,\nWith heart ablaze, and spirits bright,\nWe seek the truth and walk in light.\nFor academic excellence, our noble quest —\nTo learn and grow, and be our best."],
            ['page' => 'about', 'key' => 'anthem_chorus',       'label' => 'Anthem Chorus',            'value' => "God's Wisdom our guiding star,\nAcross the world, near and far,\nIntegrity our shield, discipline our guide,\nLeadership and service, side by side.\nGlobal citizens, hand in hand,\nBuilding a future for our land."],
            ['page' => 'about', 'key' => 'anthem_verse_2',      'label' => 'Anthem Verse 2',           'value' => "Moral rectitude, our constant aim,\nIn thought and word, we guard our name,\nWith honest hearts, and spirit true,\nIn all we do, and see us through.\nFor strength of character, a solid base,\nIn all challenges, we find our place."],

            ['page' => 'about', 'key' => 'pledge_heading',      'label' => 'Pledge Heading',           'value' => "School Pledge"],
            ['page' => 'about', 'key' => 'pledge_label',        'label' => 'Pledge Label',             'value' => "I Pledge"],
            ['page' => 'about', 'key' => 'pledge_body',         'label' => 'Pledge Body',              'value' => "I pledge to God's Wisdom International Secondary School, to uphold its core values; seek God first in all my endeavours; and strive for excellence in my pursuit of global recognition."],

            ['page' => 'about', 'key' => 'slogan_heading',      'label' => 'Slogan Heading',           'value' => "Our Slogan"],
            ['page' => 'about', 'key' => 'slogan_body',         'label' => 'Slogan Body',              'value' => "Where Excellence Meets Character."],

            /* ---------------------------------------------------
             | COMMITMENT QUOTE
             * -------------------------------------------------- */
            ['page' => 'about', 'key' => 'commitment_quote',    'label' => 'Commitment Quote',         'value' => "\"Choosing a school is one of the most significant decisions a parent will make. At God's Wisdom International Secondary School, we are not just educating children — we are preparing the architects of a better future.\""],
            ['page' => 'about', 'key' => 'commitment_cite',     'label' => 'Commitment Attribution',   'value' => "— The GWISS Family"],

            /* ---------------------------------------------------
             | CTA
             * -------------------------------------------------- */
            ['page' => 'about', 'key' => 'cta_eyebrow',         'label' => 'CTA Eyebrow',              'value' => "Join Us"],
            ['page' => 'about', 'key' => 'cta_heading',         'label' => 'CTA Heading',              'value' => "Ready to Become Part of the GWISS Family?"],
            ['page' => 'about', 'key' => 'cta_body',            'label' => 'CTA Body',                 'value' => "We invite you to join our growing family, where your child's intellectual potential will be realised and their character will be fortified. Enrol today and begin the journey toward wisdom."],
            ['page' => 'about', 'key' => 'cta_primary',         'label' => 'CTA Primary Label',        'value' => "Apply Now →"],
            ['page' => 'about', 'key' => 'cta_secondary',       'label' => 'CTA Secondary Label',      'value' => "Contact Us"],
        ];
    }
}