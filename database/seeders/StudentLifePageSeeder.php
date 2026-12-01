<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class StudentLifePageSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            /* ==========================================================
             | HERO
             * ========================================================== */
            ['key' => 'hero_status',        'label' => 'Hero Status Badge',      'value' => "Boarding & Day Community"],
            ['key' => 'hero_heading',       'label' => 'Hero Heading (use accent span)', 'value' => "Life at GWISS, {accent}Beyond the Classroom.{/accent}"],
            ['key' => 'hero_lead',          'label' => 'Hero Lead Paragraph',    'value' => "Friendships, faith, sports and service — every day at GWISS is shaped to grow the whole child. Discover the rhythm, the community and the moments that make memories."],
            ['key' => 'hero_cta_primary',   'label' => 'Hero Primary CTA',       'value' => "Explore Boarding →"],
            ['key' => 'hero_cta_secondary', 'label' => 'Hero Secondary CTA',     'value' => "See Life in Pictures"],

            /* ==========================================================
             | QUICK FACTS STRIP
             * ========================================================== */
            ['key' => 'fact_houses_value',   'label' => 'Fact: Houses (Value)',       'value' => "4"],
            ['key' => 'fact_houses_label',   'label' => 'Fact: Houses (Label)',       'value' => "Boarding Houses"],
            ['key' => 'fact_clubs_value',    'label' => 'Fact: Clubs (Value)',        'value' => "12+"],
            ['key' => 'fact_clubs_label',    'label' => 'Fact: Clubs (Label)',        'value' => "Clubs & Societies"],
            ['key' => 'fact_sports_value',   'label' => 'Fact: Sports (Value)',       'value' => "6"],
            ['key' => 'fact_sports_label',   'label' => 'Fact: Sports (Label)',       'value' => "Sports Teams"],
            ['key' => 'fact_care_value',     'label' => 'Fact: Pastoral (Value)',     'value' => "24/7"],
            ['key' => 'fact_care_label',     'label' => 'Fact: Pastoral (Label)',     'value' => "Pastoral Care"],

            /* ==========================================================
             | SIX PILLARS
             * ========================================================== */
            ['key' => 'pillars_eyebrow',     'label' => 'Pillars Eyebrow',            'value' => "Boarding Life"],
            ['key' => 'pillars_heading',     'label' => 'Pillars Heading',            'value' => "Six Pillars of Boarding Life."],
            ['key' => 'pillars_lead',        'label' => 'Pillars Lead',               'value' => "From the dormitory to the chapel, every part of the day at GWISS is designed to build knowledge, character, and community."],

            ['key' => 'pillar_1_emoji',      'label' => 'Pillar 1 Emoji',             'value' => "🏠"],
            ['key' => 'pillar_1_title',      'label' => 'Pillar 1 Title',             'value' => "Boarding Houses"],
            ['key' => 'pillar_1_body',       'label' => 'Pillar 1 Body',              'value' => "Four boarding houses, each led by resident house parents, give every student a safe, structured and caring place to call home."],
            ['key' => 'pillar_1_fact_a',     'label' => 'Pillar 1 Fact A',            'value' => "4 Houses"],
            ['key' => 'pillar_1_fact_b',     'label' => 'Pillar 1 Fact B',            'value' => "24/7 Supervision"],

            ['key' => 'pillar_2_emoji',      'label' => 'Pillar 2 Emoji',             'value' => "📚"],
            ['key' => 'pillar_2_title',      'label' => 'Pillar 2 Title',             'value' => "Academics & Prep Study"],
            ['key' => 'pillar_2_body',       'label' => 'Pillar 2 Body',              'value' => "Supervised evening prep, a quiet library and teachers who stay close help every scholar build strong study habits."],
            ['key' => 'pillar_2_fact_a',     'label' => 'Pillar 2 Fact A',            'value' => "Daily Prep"],
            ['key' => 'pillar_2_fact_b',     'label' => 'Pillar 2 Fact B',            'value' => "WAEC / NECO Aligned"],

            ['key' => 'pillar_3_emoji',      'label' => 'Pillar 3 Emoji',             'value' => "⚽"],
            ['key' => 'pillar_3_title',      'label' => 'Pillar 3 Title',             'value' => "Sports & Fitness"],
            ['key' => 'pillar_3_body',       'label' => 'Pillar 3 Body',              'value' => "Inter-house competitions and school teams keep students active, teach teamwork and turn healthy rivalry into friendship."],
            ['key' => 'pillar_3_fact_a',     'label' => 'Pillar 3 Fact A',            'value' => "6 Teams"],
            ['key' => 'pillar_3_fact_b',     'label' => 'Pillar 3 Fact B',            'value' => "Inter-house Contests"],

            ['key' => 'pillar_4_emoji',      'label' => 'Pillar 4 Emoji',             'value' => "🙏"],
            ['key' => 'pillar_4_title',      'label' => 'Pillar 4 Title',             'value' => "Faith & Chapel"],
            ['key' => 'pillar_4_body',       'label' => 'Pillar 4 Body',              'value' => "Daily devotions and a weekly chapel service root every student in the values behind our motto, \"In God We Trust.\""],
            ['key' => 'pillar_4_fact_a',     'label' => 'Pillar 4 Fact A',            'value' => "Daily Devotion"],
            ['key' => 'pillar_4_fact_b',     'label' => 'Pillar 4 Fact B',            'value' => "Weekly Chapel"],

            ['key' => 'pillar_5_emoji',      'label' => 'Pillar 5 Emoji',             'value' => "🎭"],
            ['key' => 'pillar_5_title',      'label' => 'Pillar 5 Title',             'value' => "Arts & Culture"],
            ['key' => 'pillar_5_body',       'label' => 'Pillar 5 Body',              'value' => "Music, drama, art and cultural days give creative students a stage and every student a chance to discover a new talent."],
            ['key' => 'pillar_5_fact_a',     'label' => 'Pillar 5 Fact A',            'value' => "Choir & Drama"],
            ['key' => 'pillar_5_fact_b',     'label' => 'Pillar 5 Fact B',            'value' => "Cultural Days"],

            ['key' => 'pillar_6_emoji',      'label' => 'Pillar 6 Emoji',             'value' => "🧭"],
            ['key' => 'pillar_6_title',      'label' => 'Pillar 6 Title',             'value' => "Leadership & Mentorship"],
            ['key' => 'pillar_6_body',       'label' => 'Pillar 6 Body',              'value' => "Prefects, club leaders and staff mentors guide students to take responsibility, serve others and lead with integrity."],
            ['key' => 'pillar_6_fact_a',     'label' => 'Pillar 6 Fact A',            'value' => "Prefects & Captains"],
            ['key' => 'pillar_6_fact_b',     'label' => 'Pillar 6 Fact B',            'value' => "1-on-1 Mentors"],

            /* ==========================================================
             | DAILY RHYTHM
             * ========================================================== */
            ['key' => 'rhythm_eyebrow',      'label' => 'Rhythm Eyebrow',             'value' => "A Day at GWISS"],
            ['key' => 'rhythm_heading',      'label' => 'Rhythm Heading',             'value' => "A Daily Rhythm That Builds Discipline."],
            ['key' => 'rhythm_lead',         'label' => 'Rhythm Lead',                'value' => "Structure gives students the freedom to thrive. Here is what a typical boarding weekday looks like."],
            ['key' => 'rhythm_card_title',   'label' => 'Rhythm Card Title',          'value' => "Typical Weekday"],
            ['key' => 'rhythm_card_sub',     'label' => 'Rhythm Card Subtitle',       'value' => "Times are a guide and may change slightly with the term timetable."],
            ['key' => 'rhythm_items',        'label' => 'Rhythm Items (format: TIME|Title|Body, one per line)', 'value' => "5:30 AM|Rise & Refresh|Wake-up, personal hygiene and tidying the dormitory before the day begins.\n6:30 AM|Morning Devotion|A quiet start with prayer, scripture and reflection together as a school family.\n7:15 AM|Breakfast|A hearty, nutritious breakfast to fuel the morning's lessons.\n8:00 AM – 2:00 PM|Lessons|Core subjects and electives, with a short break for snacks and fresh air.\n2:00 PM|Lunch & Rest|A full meal followed by time to relax and recharge.\n4:00 PM|Sports, Clubs & Chores|Team practice, club meetings, house duties and time for friends.\n6:00 PM|Dinner|The whole house eats together, a favourite part of the boarding day.\n7:00 PM|Supervised Prep|Homework and revision with staff on hand to help, then evening devotion and lights out."],

            /* ==========================================================
             | CLUBS
             * ========================================================== */
            ['key' => 'clubs_eyebrow',       'label' => 'Clubs Eyebrow',              'value' => "Beyond the Classroom"],
            ['key' => 'clubs_heading',       'label' => 'Clubs Heading',              'value' => "Clubs & Societies for Every Interest."],
            ['key' => 'clubs_lead',          'label' => 'Clubs Lead',                 'value' => "Whether your child loves to debate, build, perform or serve, there is a club where they belong."],
            ['key' => 'clubs_items',         'label' => 'Clubs (format: EMOJI|Title|Body, one per line)', 'value' => "🎤|Debate & Public Speaking|Confidence, logic and a strong voice.\n📰|Press Club|Reporting, writing and the school newsletter.\n🔬|Science & JETS|Experiments, projects and fairs.\n💻|ICT & Coding|Digital skills for tomorrow's world.\n🎶|Choir & Music|Voices and instruments in harmony.\n🎭|Drama & Literary|Stage plays, poetry and storytelling.\n🎨|Art & Craft|Drawing, painting and creative design.\n♟️|Chess Club|Strategy, patience and focus.\n💼|Entrepreneurship|Business ideas and money skills.\n🌱|Environmental Club|Gardening and caring for our campus.\n🤝|Red Cross & Service|First aid and community outreach.\n📖|Bible & Fellowship|Study, prayer and encouragement."],

            /* ==========================================================
             | SPORTS
             * ========================================================== */
            ['key' => 'sports_eyebrow',      'label' => 'Sports Eyebrow',             'value' => "Play With Purpose"],
            ['key' => 'sports_heading',      'label' => 'Sports Heading',             'value' => "Sports That Build Body and Character."],
            ['key' => 'sports_lead',         'label' => 'Sports Lead',                'value' => "Healthy competition teaches resilience, fair play and teamwork — lessons that last long after the final whistle."],
            ['key' => 'sports_items',        'label' => 'Sports (format: EMOJI|Title|Sub, one per line)', 'value' => "⚽|Football|Boys & Girls\n🏀|Basketball|Inter-house\n🏃|Athletics|Track & Field\n🏐|Volleyball|School Team\n🏓|Table Tennis|Singles & Doubles\n🏸|Badminton|Singles & Doubles"],

            /* ==========================================================
             | FAITH & CHAPEL
             * ========================================================== */
            ['key' => 'faith_eyebrow',       'label' => 'Faith Eyebrow',              'value' => "Faith & Chapel"],
            ['key' => 'faith_heading',       'label' => 'Faith Heading (use {accent}...{/accent})', 'value' => "Wisdom Begins With {accent}Faith.{/accent}"],
            ['key' => 'faith_lead',          'label' => 'Faith Lead',                 'value' => "Faith is the foundation of everything we do. Our students grow in knowledge, and also in humility, gratitude and a strong moral compass."],
            ['key' => 'faith_items',         'label' => 'Faith Items (one per line)', 'value' => "Daily morning and evening devotions\nWeekly chapel service for the whole school\nBible study and fellowship groups\nService projects that put faith into action"],
            ['key' => 'faith_verse',         'label' => 'Faith Verse',                'value' => "\"The fear of the Lord is the beginning of wisdom.\""],
            ['key' => 'faith_verse_ref',     'label' => 'Faith Verse Reference',      'value' => "Proverbs 9:10"],

            /* ==========================================================
             | WELLBEING / MENTORSHIP
             * ========================================================== */
            ['key' => 'well_eyebrow',        'label' => 'Wellbeing Eyebrow',          'value' => "Care & Mentorship"],
            ['key' => 'well_heading',        'label' => 'Wellbeing Heading',          'value' => "Every Child Known, Every Child Supported."],
            ['key' => 'well_lead',           'label' => 'Wellbeing Lead',             'value' => "Parents can trust that their child is looked after, guided and encouraged at every step."],
            ['key' => 'well_items',          'label' => 'Wellbeing Cards (format: EMOJI|Title|Body, one per line)', 'value' => "🛡️|Pastoral Care|Resident house parents and staff are always on hand, so students always have an adult they trust to turn to.\n🌟|Mentorship|Each student is guided by a staff mentor who tracks progress, celebrates wins and helps with challenges.\n💚|Health & Wellbeing|Balanced meals, enough rest and regular activity support healthy bodies, and open conversations support healthy minds."],

            /* ==========================================================
             | RULES TEASER
             * ========================================================== */
            ['key' => 'rules_eyebrow',       'label' => 'Rules Eyebrow',              'value' => "Our Standards"],
            ['key' => 'rules_heading',       'label' => 'Rules Heading',              'value' => "Clear Rules, Fair Expectations."],
            ['key' => 'rules_body',          'label' => 'Rules Body',                 'value' => "Good order helps everyone thrive. Our school rules cover conduct, uniform, boarding routines and visiting arrangements, so families always know what to expect."],
            ['key' => 'rules_cta',           'label' => 'Rules CTA Label',            'value' => "Read School Rules →"],

            /* ==========================================================
             | GALLERY
             * ========================================================== */
            ['key' => 'gallery_eyebrow',     'label' => 'Gallery Eyebrow',            'value' => "Life in Pictures"],
            ['key' => 'gallery_heading',     'label' => 'Gallery Heading',            'value' => "Moments That Make Memories."],
            ['key' => 'gallery_lead',        'label' => 'Gallery Lead',               'value' => "A glimpse of the friendships, celebrations and everyday joy that fill life at GWISS."],
            ['key' => 'gallery_items',       'label' => 'Gallery Captions (one per line)', 'value' => "Boarding House Life\nInter-House Sports\nChapel Service\nClub Activities\nCultural Day"],

            /* ==========================================================
             | FINAL CTA
             * ========================================================== */
            ['key' => 'cta_eyebrow',         'label' => 'CTA Eyebrow',                'value' => "Join Us"],
            ['key' => 'cta_heading',         'label' => 'CTA Heading (use {accent}...{/accent})', 'value' => "Ready for Your Child to Be Part of {accent}Our Story?{/accent}"],
            ['key' => 'cta_body',            'label' => 'CTA Body',                   'value' => "Come and see for yourself what makes life at GWISS special. Apply today, or get in touch and we will gladly answer your questions."],
            ['key' => 'cta_primary',         'label' => 'CTA Primary Label',          'value' => "Apply Now →"],
            ['key' => 'cta_secondary',       'label' => 'CTA Secondary Label',        'value' => "Contact Us"],
        ];

        $rows = array_map(function ($row) {
            return array_merge(['page' => 'student_life'], $row);
        }, $rows);

        DB::table('page_contents')->upsert(
            $rows,
            ['page', 'key'],
            ['label', 'value']
        );

        Cache::forget('student_life_page_content');

        $this->command->info('Student Life page seeded: ' . count($rows) . ' rows.');
    }
}