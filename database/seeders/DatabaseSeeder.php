<?php

namespace Database\Seeders;

use App\Laravel\Models\Article;
use App\Laravel\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            UserSeeder::class,
            PageSeeder::class,
        ]);

        for ($i = 1; $i <= 10; $i++) {

            $user = User::create([
                'name'  => fake()->name(),
                'email' => 'user' . $i . '@gmail.com',
                'password' => bcrypt('password'),
            ]);

            $pool = collect($this->articlePool())->shuffle()->values();

            for ($j = 1; $j <= 10; $j++) {
                $createdAt = fake()->dateTimeBetween('-60 days', 'now');
                $article   = $pool[($j - 1) % $pool->count()];

                Article::create([
                    'user_id'     => $user->id,
                    'name'        => $article['name'],
                    'description' => collect($article['paragraphs'])
                        ->map(fn($p) => '<p>' . $p . '</p>')
                        ->implode("\n"),
                    'view'        => fake()->numberBetween(100, 500),
                    // 'featured_until' => rand(0, 1) ? now()->addDays(rand(1, 60)) : null,
                    // 'is_featured' => rand(0, 1),
                    'created_at'  => $createdAt,
                    'updated_at'  => $createdAt,
                ]);
            }
        }
    }

    private function articlePool(): array
    {
        return [
            [
                'name' => 'The Growing Importance of Digital Literacy in the Modern Workplace',
                'paragraphs' => [
                    'As organizations continue to adopt digital tools across every department, digital literacy has become a core professional competency rather than a specialized skill. Employees are now expected to navigate collaborative platforms, interpret data, and protect sensitive information with confidence.',
                    'Research consistently shows that teams with strong digital skills adapt more quickly to change and make better use of the technology available to them. Investing in structured training programs helps close skill gaps and reduces the friction that often accompanies new software rollouts.',
                    'Looking ahead, employers should treat digital literacy as an ongoing process rather than a one-time initiative. Regular assessments, mentorship, and accessible learning resources will ensure that the workforce remains capable as technology evolves.',
                ],
            ],
            [
                'name' => 'Sustainable Business Practices: Balancing Profitability and Environmental Responsibility',
                'paragraphs' => [
                    'Sustainability is no longer viewed as a peripheral concern for businesses. Consumers, investors, and regulators increasingly expect organizations to demonstrate measurable progress in reducing their environmental impact.',
                    'Companies that integrate sustainability into their core strategy often discover long-term cost savings through improved energy efficiency, waste reduction, and more resilient supply chains. These benefits frequently outweigh the initial investment required to transition.',
                    'To succeed, leadership must set clear targets, report progress transparently, and involve employees at every level. Sustainable practices are most effective when they become part of the organizational culture rather than a separate compliance exercise.',
                ],
            ],
            [
                'name' => 'Effective Time Management Strategies for Busy Professionals',
                'paragraphs' => [
                    'Managing time effectively is one of the most valuable skills a professional can develop. With competing priorities and constant interruptions, structured planning is essential for maintaining both productivity and well-being.',
                    'One widely recommended approach is to identify the most important tasks at the start of each day and allocate dedicated, uninterrupted time to complete them. Prioritization frameworks, such as separating urgent from important work, help prevent reactive decision-making.',
                    'Equally important is the ability to set boundaries. Scheduling regular breaks, limiting unnecessary meetings, and reviewing progress at the end of each week allow professionals to sustain high performance without risking burnout.',
                ],
            ],
            [
                'name' => 'Understanding the Role of Data Privacy in Contemporary Online Services',
                'paragraphs' => [
                    'The collection and use of personal data has become a defining issue for online services. Users are increasingly aware of how their information is stored, shared, and monetized, and they expect clear accountability from the platforms they rely on.',
                    'Regulatory frameworks around the world now require organizations to obtain informed consent, limit data retention, and notify users in the event of a breach. Compliance, however, should be viewed as a baseline rather than the ultimate goal.',
                    'Organizations that prioritize privacy by design build lasting trust with their audience. Transparent policies, secure infrastructure, and minimal data collection are practical steps that demonstrate genuine respect for user rights.',
                ],
            ],
            [
                'name' => 'Building Resilient Teams Through Clear Communication and Shared Goals',
                'paragraphs' => [
                    'Resilient teams are not defined by the absence of challenges but by their ability to respond to them constructively. Clear communication is the foundation of that ability, ensuring that expectations, responsibilities, and feedback are understood by everyone.',
                    'Leaders can strengthen collaboration by establishing shared goals and encouraging open dialogue. When team members feel heard and informed, they are more willing to share concerns early and contribute creative solutions.',
                    'Over time, consistent communication practices reduce misunderstandings and improve trust. This stability allows teams to maintain focus and momentum, even during periods of significant change.',
                ],
            ],
            [
                'name' => 'The Benefits of Lifelong Learning in an Evolving Job Market',
                'paragraphs' => [
                    'Rapid technological and economic change means that skills acquired early in a career may not remain relevant indefinitely. Lifelong learning enables professionals to stay adaptable and open to new opportunities.',
                    'Learning does not need to be limited to formal education. Online courses, professional communities, mentorship, and hands-on projects all provide valuable ways to expand knowledge and apply it in practice.',
                    'Employers also benefit when they support continuous development. Organizations that encourage learning tend to retain talent more effectively and respond more confidently to shifts in their industry.',
                ],
            ],
            [
                'name' => 'Promoting Workplace Well-Being: Why Mental Health Deserves Attention',
                'paragraphs' => [
                    'Workplace well-being has a direct influence on engagement, performance, and retention. Organizations that acknowledge the importance of mental health create environments where employees can do their best work.',
                    'Practical measures include offering flexible schedules, providing access to counseling services, and training managers to recognize early signs of stress. Open conversations about mental health also help reduce stigma and encourage people to seek support.',
                    'Ultimately, well-being initiatives are most effective when they are supported by leadership and embedded in everyday practice. A healthy workplace is a sustainable one.',
                ],
            ],
            [
                'name' => 'How Small Businesses Can Leverage Technology to Compete Effectively',
                'paragraphs' => [
                    'Small businesses face the challenge of competing with larger organizations that have greater resources. Fortunately, affordable technology has leveled the playing field, offering tools for marketing, accounting, customer service, and operations.',
                    'Cloud-based software allows small teams to automate repetitive tasks and focus on activities that generate real value. Analytics tools also provide insight into customer behavior, supporting more informed decision-making.',
                    'The key to success lies in choosing solutions that match actual business needs rather than adopting every new trend. A deliberate, step-by-step approach to technology adoption delivers the best long-term results.',
                ],
            ],
            [
                'name' => 'Principles of Effective Leadership in Times of Organizational Change',
                'paragraphs' => [
                    'Periods of organizational change place significant demands on leaders. Employees look to their managers for direction, reassurance, and honest information about what lies ahead.',
                    'Effective leaders communicate the reasons for change clearly, involve their teams in planning, and acknowledge the concerns that naturally arise. Consistency and transparency are essential to maintaining credibility throughout the transition.',
                    'Equally important is the willingness to listen and adjust. Leaders who remain flexible and responsive are better positioned to guide their organizations toward successful and lasting outcomes.',
                ],
            ],
            [
                'name' => 'A Practical Guide to Developing Strong Personal Financial Habits',
                'paragraphs' => [
                    'Strong financial habits begin with awareness. Tracking income and expenses provides a clear picture of spending patterns and highlights areas where adjustments can be made.',
                    'Building an emergency fund, setting realistic savings goals, and managing debt responsibly are foundational steps toward financial stability. Automating contributions can make these habits easier to maintain over time.',
                    'Financial planning is a long-term commitment rather than a quick fix. Reviewing goals regularly and seeking reliable information allows individuals to make confident decisions as their circumstances change.',
                ],
            ],
        ];
    }
}
