<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogPostSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = [
            'Marriage Guidance',
            'Family Advice',
            'Profile Tips',
            'Islamic Perspective',
        ];

        $tags = [
            'Bangladesh',
            'Matrimony',
            'Marriage',
            'Family',
            'Compatibility',
            'Nikah',
            'Profile Advice',
            'Communication',
            'Islamic Guidance',
            'Bride Groom Search',
        ];

        $categoryModels = [];
        foreach ($categories as $name) {
            $categoryModels[$name] = BlogCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        $tagModels = [];
        foreach ($tags as $name) {
            $tagModels[$name] = BlogTag::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        $posts = [
            [
                'title' => 'How to Build a Strong Matrimony Profile in Bangladesh',
                'category' => 'Profile Tips',
                'image' => 'b1.jpeg',
                'published_at' => '2025-01-08 10:00:00',
                'excerpt' => 'A strong matrimony profile should be honest, complete, and respectful. Small details often make the biggest difference in getting serious responses.',
                'tags' => ['Bangladesh', 'Matrimony', 'Profile Advice', 'Bride Groom Search'],
                'content' => <<<HTML
<p>Many members create a profile quickly and then wonder why serious proposals do not arrive. In practice, a strong matrimony profile in Bangladesh needs clarity, honesty, and proper family context.</p>
<p>Start with accurate personal information. Education, profession, family background, marital expectations, and location should be filled carefully. Avoid vague lines that do not help families understand who you are.</p>
<p>Photos also matter. Use clear and respectful images that represent you properly. A good profile photo builds initial trust, especially when families are reviewing multiple biodatas or profiles at the same time.</p>
<p>Finally, write with sincerity. Do not try to sound impressive through exaggeration. A realistic profile attracts better matches and saves time for everyone involved.</p>
HTML,
            ],
            [
                'title' => 'Questions Families Should Ask Before Finalizing a Match',
                'category' => 'Family Advice',
                'image' => 'b2.jpeg',
                'published_at' => '2025-01-18 12:15:00',
                'excerpt' => 'Before moving toward marriage, families should ask practical questions about values, expectations, responsibilities, and long-term plans.',
                'tags' => ['Family', 'Marriage', 'Compatibility', 'Bangladesh'],
                'content' => <<<HTML
<p>In Bangladesh, marriage is not only a decision between two people. It also involves families, expectations, and future responsibilities. That is why practical questions must be asked early.</p>
<p>Families should discuss education, profession, living arrangements, religious practice, financial responsibility, and expectations around parents. These are not uncomfortable topics. They are necessary topics.</p>
<p>It is also wise to understand communication style and decision-making habits. A person may look ideal on paper, but daily life depends heavily on patience, respect, and maturity.</p>
<p>When families address these issues properly, they reduce confusion later. A clear process leads to stronger marriages and fewer misunderstandings after nikah.</p>
HTML,
            ],
            [
                'title' => 'Why Honesty Matters More Than Presentation in Marriage Search',
                'category' => 'Marriage Guidance',
                'image' => 'b3.jpeg',
                'published_at' => '2025-02-03 09:30:00',
                'excerpt' => 'Good presentation may create interest, but honesty creates trust. In marriage search, trust is what actually moves a family forward.',
                'tags' => ['Marriage', 'Communication', 'Compatibility', 'Matrimony'],
                'content' => <<<HTML
<p>Families often spend too much energy trying to present a perfect image. In reality, honesty is far more valuable than polished presentation. A marriage should begin with trust, not confusion.</p>
<p>If there are important details about education, work, family structure, or expectations, they should be shared properly. Hiding them may create short-term convenience but long-term damage.</p>
<p>Most serious families appreciate transparency. They do not expect perfection. They expect clarity, respect, and consistency between what is said and what is true.</p>
<p>When the process stays honest from the beginning, both sides can make a better decision with confidence and peace of mind.</p>
HTML,
            ],
            [
                'title' => 'Balancing Deen and Compatibility in a Modern Marriage Search',
                'category' => 'Islamic Perspective',
                'image' => 'st1.jpeg',
                'published_at' => '2025-02-14 14:00:00',
                'excerpt' => 'A sound marriage decision should consider both religious commitment and everyday compatibility. One should not be separated from the other.',
                'tags' => ['Islamic Guidance', 'Nikah', 'Marriage', 'Compatibility'],
                'content' => <<<HTML
<p>Many people speak about deen in marriage, but practical compatibility is equally important. A successful nikah usually depends on both religious commitment and day-to-day understanding.</p>
<p>Families should consider values, modesty, respect, and sincerity. At the same time, they should also look at education, communication style, work expectations, and how both people handle responsibility.</p>
<p>These are not opposing concerns. They support each other. A marriage rooted in deen should also be realistic about daily life, emotional needs, and family involvement.</p>
<p>When both dimensions are considered together, the decision becomes stronger and more balanced.</p>
HTML,
            ],
            [
                'title' => 'Common Mistakes Members Make While Sending Interest',
                'category' => 'Profile Tips',
                'image' => 'st2.jpeg',
                'published_at' => '2025-02-27 11:20:00',
                'excerpt' => 'Sending interest without reading the profile, ignoring family expectations, or acting without seriousness can damage your chances immediately.',
                'tags' => ['Matrimony', 'Profile Advice', 'Communication', 'Bride Groom Search'],
                'content' => <<<HTML
<p>One common mistake in online matrimony is sending interest randomly. Serious families notice this quickly. If someone has not even read the profile properly, the lack of seriousness becomes obvious.</p>
<p>Before sending interest, review age, location, religious expectations, family background, and plan for marriage. If the basics do not align, it is better not to proceed.</p>
<p>Another mistake is contacting too casually. Matrimony communication should remain respectful and purposeful. The goal is not entertainment. The goal is a serious marital decision.</p>
<p>A thoughtful interest always performs better than a careless one.</p>
HTML,
            ],
            [
                'title' => 'How Parents Can Support Children During Marriage Search',
                'category' => 'Family Advice',
                'image' => 'st3.jpeg',
                'published_at' => '2025-03-09 10:10:00',
                'excerpt' => 'Parents play an important role in marriage search, but support works best when it combines guidance, listening, and realistic expectations.',
                'tags' => ['Family', 'Bangladesh', 'Marriage', 'Communication'],
                'content' => <<<HTML
<p>In Bangladeshi society, parents are central to the marriage process. Their guidance is valuable, but the best support comes when they listen carefully as well as advise wisely.</p>
<p>Parents should help verify families, ask practical questions, and protect their children from poor decisions. At the same time, they should understand the emotional and personal expectations of the son or daughter involved.</p>
<p>Unrealistic pressure often delays good matches. Balanced support helps children remain serious without becoming discouraged.</p>
<p>When parents and children work as a team, the process becomes healthier and more effective.</p>
HTML,
            ],
            [
                'title' => 'What Makes a Marriage Proposal Feel Serious and Respectful',
                'category' => 'Marriage Guidance',
                'image' => 'st4.jpeg',
                'published_at' => '2025-03-21 13:45:00',
                'excerpt' => 'A serious proposal is clear, respectful, and family-aware. Tone and process matter as much as profile information.',
                'tags' => ['Marriage', 'Communication', 'Family', 'Matrimony'],
                'content' => <<<HTML
<p>A proposal feels serious when the approach is respectful from the beginning. That means proper greetings, clear introduction, and no unnecessary casual behavior.</p>
<p>Families should understand why the proposal is being made and what points of compatibility are being considered. This shows that the interest is based on thought, not impulse.</p>
<p>Respect also means allowing time for response and not applying inappropriate pressure. Matrimony decisions require reflection, verification, and family discussion.</p>
<p>When the tone stays mature, the proposal receives better consideration.</p>
HTML,
            ],
            [
                'title' => 'Choosing Between Early Excitement and Long-Term Compatibility',
                'category' => 'Marriage Guidance',
                'image' => 'st5.jpeg',
                'published_at' => '2025-04-04 09:50:00',
                'excerpt' => 'A promising marriage should be evaluated by long-term compatibility, not only by first impressions or emotional excitement.',
                'tags' => ['Compatibility', 'Marriage', 'Bangladesh', 'Family'],
                'content' => <<<HTML
<p>It is easy to become excited by a first impression, especially when a profile looks ideal. But marriage decisions require a deeper evaluation than immediate enthusiasm.</p>
<p>Long-term compatibility includes values, family adjustment, communication habits, financial outlook, religious practice, and emotional stability. These are the factors that remain after the initial excitement fades.</p>
<p>Families and individuals should ask whether the match feels sustainable, not only attractive. The right decision is usually the one that still looks strong after careful thought.</p>
<p>Choosing with patience often prevents regret later.</p>
HTML,
            ],
            [
                'title' => 'Why Location and Family Culture Still Matter in Bangladesh',
                'category' => 'Family Advice',
                'image' => 'st6.jpeg',
                'published_at' => '2025-04-19 15:05:00',
                'excerpt' => 'Even in a more connected society, location and family culture remain major factors in marriage compatibility across Bangladesh.',
                'tags' => ['Bangladesh', 'Family', 'Compatibility', 'Marriage'],
                'content' => <<<HTML
<p>Modern communication has made cross-city marriage discussions easier, but location and family culture still matter. A family from Dhaka may approach lifestyle very differently from a family in another district.</p>
<p>That does not mean distant matches cannot work. It means expectations should be discussed openly. Living arrangements, visiting parents, work location, and social customs all affect married life.</p>
<p>Ignoring these issues can create pressure later. Addressing them early creates realism and understanding.</p>
<p>Good matches are not limited by geography, but they must respect practical realities.</p>
HTML,
            ],
            [
                'title' => 'Preparing for Nikah With the Right Mindset',
                'category' => 'Islamic Perspective',
                'image' => 'st7.jpeg',
                'published_at' => '2025-05-02 10:35:00',
                'excerpt' => 'Nikah is not just an event. It is the start of responsibility, mercy, patience, and partnership. Preparation should reflect that.',
                'tags' => ['Nikah', 'Islamic Guidance', 'Marriage', 'Family'],
                'content' => <<<HTML
<p>Many people prepare for nikah by focusing only on arrangements, clothing, and ceremony. These matter, but the mindset before marriage matters far more.</p>
<p>A person preparing for nikah should think about patience, responsibility, communication, financial discipline, and respect for both families. Marriage is not only a social milestone. It is an amanah.</p>
<p>Learning how to disagree respectfully, how to manage expectations, and how to support a spouse emotionally is part of preparation too.</p>
<p>A strong beginning often comes from serious preparation before the wedding day arrives.</p>
HTML,
            ],
            [
                'title' => 'When to Move Forward and When to Politely Step Back',
                'category' => 'Marriage Guidance',
                'image' => 'st8.jpeg',
                'published_at' => '2025-05-18 12:00:00',
                'excerpt' => 'Not every conversation should become a marriage. Knowing when to proceed and when to step back respectfully is part of maturity.',
                'tags' => ['Communication', 'Marriage', 'Compatibility', 'Matrimony'],
                'content' => <<<HTML
<p>Sometimes a proposal looks promising at first but becomes uncertain after a few discussions. This is normal. Not every interaction should end in marriage.</p>
<p>If important values do not align, or if communication reveals repeated concerns, it is better to step back respectfully. Dragging the process without confidence wastes time for everyone involved.</p>
<p>At the same time, people should not reject a good match over small and unrealistic expectations. The key is to distinguish between a manageable difference and a serious incompatibility.</p>
<p>Mature decisions protect both dignity and time.</p>
HTML,
            ],
            [
                'title' => 'A Practical Guide to Serious Online Matrimony Communication',
                'category' => 'Profile Tips',
                'image' => 'st9.jpeg',
                'published_at' => '2025-06-01 11:40:00',
                'excerpt' => 'Online matrimony communication should remain respectful, focused, and properly paced. Good communication prevents many avoidable problems.',
                'tags' => ['Communication', 'Matrimony', 'Profile Advice', 'Bangladesh'],
                'content' => <<<HTML
<p>Online communication is now a standard part of matrimony, but many people still approach it incorrectly. The tone should remain respectful and relevant to marriage.</p>
<p>Introduce yourself properly, keep the discussion clear, and avoid unnecessary emotional familiarity in the early stages. Families should be informed at the right time rather than kept outside important developments.</p>
<p>Questions should help evaluate compatibility, not simply continue conversation without purpose. The goal is to decide whether the process should move forward responsibly.</p>
<p>Clear communication saves time and builds trust.</p>
HTML,
            ],
        ];

        foreach ($posts as $postData) {
            $category = $categoryModels[$postData['category']];
            $sourcePath = public_path('Sonali/' . $postData['image']);
            $targetPath = 'blog-posts/' . $postData['image'];

            if (is_file($sourcePath)) {
                Storage::disk('public')->put($targetPath, file_get_contents($sourcePath));
            }

            $post = BlogPost::updateOrCreate(
                ['slug' => Str::slug($postData['title'])],
                [
                    'category_id' => $category->id,
                    'title' => $postData['title'],
                    'slug' => Str::slug($postData['title']),
                    'excerpt' => $postData['excerpt'],
                    'content' => $postData['content'],
                    'feature_image' => is_file($sourcePath) ? $targetPath : null,
                    'is_published' => true,
                    'published_at' => $postData['published_at'],
                ]
            );

            $post->tags()->sync(
                collect($postData['tags'])
                    ->map(fn ($tagName) => $tagModels[$tagName]->id)
                    ->all()
            );
        }
    }
}
