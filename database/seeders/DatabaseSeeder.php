<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Program;
use App\Models\News;
use App\Models\Resource;
use App\Models\CommunityImpact;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\Partner;
use App\Models\Donation;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@cicend.org',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
            'profession' => 'NGO Administrator',
            'bio' => 'Leading CICEND\'s digital transformation and community engagement initiatives.',
            'email_verified_at' => now(),
        ]);

        // Create Sample Members
        $members = [
            ['name' => 'John Doe', 'email' => 'john@example.com', 'profession' => 'Software Engineer', 'skills' => ['Web Development', 'Project Management']],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com', 'profession' => 'Teacher', 'skills' => ['Education', 'Training']],
            ['name' => 'Michael Johnson', 'email' => 'michael@example.com', 'profession' => 'Doctor', 'skills' => ['Healthcare', 'First Aid']],
        ];

        foreach ($members as $member) {
            User::create([
                'name' => $member['name'],
                'email' => $member['email'],
                'password' => Hash::make('password'),
                'role' => 'member',
                'is_active' => true,
                'profession' => $member['profession'],
                'skills' => $member['skills'],
                'email_verified_at' => now(),
            ]);
        }

        // Create Programs
        $programs = [
            [
                'title' => 'Education for All',
                'description' => 'Providing quality education to underprivileged children in rural communities.',
                'content' => '<p>Our Education for All program focuses on building schools, training teachers, and providing educational materials.</p>',
                'category' => 'Education',
                'status' => 'active',
                'location' => 'Rural Communities',
                'beneficiaries_count' => 2500,
                'budget' => 150000,
                'start_date' => now()->subMonths(6),
                'is_featured' => true,
            ],
            [
                'title' => 'Clean Water Initiative',
                'description' => 'Building wells and water purification systems in communities without access to clean water.',
                'content' => '<p>Access to clean water is a fundamental human right. Our Clean Water Initiative provides sustainable water solutions.</p>',
                'category' => 'Health',
                'status' => 'active',
                'location' => 'Arid Regions',
                'beneficiaries_count' => 5000,
                'budget' => 200000,
                'start_date' => now()->subMonths(12),
                'is_featured' => true,
            ],
            [
                'title' => 'Women Empowerment Program',
                'description' => 'Vocational training and microfinance support for women entrepreneurs.',
                'content' => '<p>Empowering women through skills training, business mentorship, and access to microloans.</p>',
                'category' => 'Economic Development',
                'status' => 'active',
                'location' => 'Urban & Rural Areas',
                'beneficiaries_count' => 1200,
                'budget' => 80000,
                'start_date' => now()->subMonths(3),
                'is_featured' => true,
            ],
        ];

        foreach ($programs as $program) {
            Program::create($program);
        }

        // Create News Articles
        $news = [
            [
                'title' => 'CICEND Reaches Milestone: 10,000 Lives Impacted',
                'excerpt' => 'We are thrilled to announce that our programs have now reached over 10,000 beneficiaries.',
                'content' => '<p>This milestone represents years of dedicated work by our team, volunteers, and donors.</p>',
                'category' => 'Announcement',
                'author_id' => $admin->id,
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'New School Opens in Rural Community',
                'excerpt' => 'Thanks to our Education for All program, a new primary school has been inaugurated.',
                'content' => '<p>The new school features 6 classrooms, a library, and computer lab.</p>',
                'category' => 'Success Story',
                'author_id' => $admin->id,
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now()->subDays(5),
            ],
        ];

        foreach ($news as $article) {
            News::create($article);
        }

        // Create Resources
        Resource::create(['title' => 'Annual Report 2024', 'description' => 'Our comprehensive annual report.', 'type' => 'document', 'category' => 'Reports', 'is_published' => true]);
        Resource::create(['title' => 'Volunteer Handbook', 'description' => 'Everything about volunteering with CICEND.', 'type' => 'document', 'category' => 'Guides', 'is_published' => true]);

        // Create Community Impacts
        $programIds = Program::pluck('id')->toArray();
        CommunityImpact::create([
            'title' => 'New Well in Mabira Village',
            'description' => 'A new borehole providing clean water to over 500 families.',
            'location' => 'Mabira Village',
            'region' => 'Eastern Region',
            'impact_type' => 'Water & Sanitation',
            'beneficiaries_count' => 2500,
            'program_id' => $programIds[1] ?? null,
            'is_published' => true,
            'start_date' => now()->subDays(30),
        ]);

        // Create Team Members
        TeamMember::create(['name' => 'Dr. Sarah Nakamya', 'position' => 'Executive Director', 'bio' => '15+ years in nonprofit management.', 'order' => 1, 'is_published' => true]);
        TeamMember::create(['name' => 'James Okello', 'position' => 'Programs Director', 'bio' => 'Oversees all program implementation.', 'order' => 2, 'is_published' => true]);
        TeamMember::create(['name' => 'Mary Achieng', 'position' => 'Finance Manager', 'bio' => 'Ensures financial transparency.', 'order' => 3, 'is_published' => true]);

        // Create Testimonials
        Testimonial::create([
            'name' => 'Grace Namukasa',
            'position' => 'Beneficiary',
            'organization' => 'Education Program',
            'content' => 'Thanks to CICEND, my children can now attend school. The education program has given our family hope.',
            'rating' => 5,
            'is_featured' => true,
            'is_published' => true,
        ]);

        // Create Partners
        Partner::create(['name' => 'Global Health Foundation', 'website' => 'https://example.com', 'is_published' => true, 'order' => 1]);
        Partner::create(['name' => 'Education First International', 'website' => 'https://example.com', 'is_published' => true, 'order' => 2]);
        Partner::create(['name' => 'Water for Life', 'website' => 'https://example.com', 'is_published' => true, 'order' => 3]);

        // Create Sample Donations
        Donation::create(['donor_name' => 'Robert Smith', 'donor_email' => 'robert@example.com', 'amount' => 250, 'status' => 'completed', 'transaction_id' => 'TXN' . strtoupper(uniqid()), 'currency' => 'USD']);
        Donation::create(['donor_name' => 'Maria Garcia', 'donor_email' => 'maria@example.com', 'amount' => 100, 'status' => 'completed', 'transaction_id' => 'TXN' . strtoupper(uniqid()), 'currency' => 'USD']);
        Donation::create(['donor_name' => 'Tech Company Inc.', 'donor_email' => 'csr@techcompany.com', 'amount' => 5000, 'status' => 'completed', 'transaction_id' => 'TXN' . strtoupper(uniqid()), 'currency' => 'USD']);

        // Create Settings
        $settings = [
            'site_name' => 'CICEND',
            'site_tagline' => 'Empowering Communities, Transforming Lives',
            'site_description' => 'CICEND is a non-governmental organization dedicated to sustainable community development.',
            'contact_email' => 'info@cicend.org',
            'contact_phone' => '+256 700 123456',
            'address' => '123 Development Way, Kampala, Uganda',
            'facebook_url' => 'https://facebook.com/cicend',
            'twitter_url' => 'https://twitter.com/cicend',
            'stat_beneficiaries' => '15000',
            'stat_communities' => '45',
            'stat_volunteers' => '250',
            'stat_projects' => '32',
        ];

        foreach ($settings as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }
    }
}
