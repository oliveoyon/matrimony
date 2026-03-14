<?php

namespace Database\Seeders;

use App\Models\SuccessStory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SuccessStorySeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $stories = [
            [
                'title' => 'A Family Introduction That Turned Into Forever',
                'location' => 'Dhaka, Bangladesh',
                'married_at' => '2024-01-12',
                'published_at' => '2024-02-01 10:00:00',
                'excerpt' => 'After a respectful family introduction and a few meaningful conversations, Rahat and Muntaha found the clarity and comfort they were both looking for in marriage.',
                'content' => <<<HTML
<p>Rahat from Mirpur and Muntaha from Dhanmondi first connected through their families, who were both searching for a sincere and practicing life partner. What began as a careful introduction soon became a comfortable exchange of values, family expectations, and future plans.</p>
<p>Both families appreciated the honesty on each side. Rahat was clear about wanting a simple marriage built on deen, respect, and stability. Muntaha wanted someone who valued family, emotional maturity, and responsibility. Their conversations remained focused, warm, and purposeful.</p>
<p>Within a short time, both families visited each other. The positive understanding between the two homes made the process easier. After istikhara and mutual agreement, they decided to move forward and were married in Dhaka with close relatives present.</p>
<p>Today they often say the most important part was not speed, but clarity. They entered marriage with realistic expectations and shared values, which gave them confidence from the beginning.</p>
HTML,
            ],
            [
                'title' => 'From Chattogram to Rajshahi, One Trusted Match',
                'location' => 'Rajshahi, Bangladesh',
                'married_at' => '2024-02-18',
                'published_at' => '2024-03-05 12:30:00',
                'excerpt' => 'Distance did not matter when both families found trust, compatibility, and a strong sense of responsibility in the match.',
                'content' => <<<HTML
<p>Saif lived in Chattogram for work while Nusrat was based in Rajshahi with her family. Their match was first discussed through a relative who believed their priorities aligned well. Both were looking for a marriage based on respect, simplicity, and family support.</p>
<p>Because they lived in different cities, their families spent time verifying details properly and arranging structured conversations. Instead of treating the distance as a problem, they focused on whether communication and values were strong enough for a long-term commitment.</p>
<p>That approach worked. Saif and Nusrat discovered they had a similar outlook on marriage, financial planning, and caring for parents. After a few in-person meetings and family discussions, the decision became straightforward.</p>
<p>Their wedding in Rajshahi was modest and elegant. Both families still mention how peace of mind came from the transparency shown from the first day.</p>
HTML,
            ],
            [
                'title' => 'A Practical Match Built on Respect and Simplicity',
                'location' => 'Khulna, Bangladesh',
                'married_at' => '2024-03-09',
                'published_at' => '2024-03-25 09:15:00',
                'excerpt' => 'Tanim and Sadia moved forward with confidence because they kept the process respectful, realistic, and family-centered from the beginning.',
                'content' => <<<HTML
<p>Tanim, an engineer from Khulna, wanted a marriage based on stability and clear communication. Sadia, a teacher from Jashore, wanted a family that valued manners, trust, and an educated environment. Their first introduction quickly showed there was a balanced understanding between them.</p>
<p>They discussed practical matters early: where they would live, how they viewed work after marriage, and how they would support both families. These were not difficult conversations. In fact, they made the process easier.</p>
<p>As both families became more comfortable, the formal steps were completed without unnecessary complications. Everyone appreciated that neither side tried to present an unrealistic image.</p>
<p>They now describe their marriage as a calm beginning built on honesty. That foundation helped them start life together with less confusion and more confidence.</p>
HTML,
            ],
            [
                'title' => 'When Shared Values Made the Decision Easy',
                'location' => 'Sylhet, Bangladesh',
                'married_at' => '2024-04-06',
                'published_at' => '2024-04-20 11:00:00',
                'excerpt' => 'Arif and Humaira found that shared family values and similar expectations made their marriage decision feel natural and steady.',
                'content' => <<<HTML
<p>Arif and Humaira were each searching for more than a profile match. They wanted a home environment that felt familiar in values, respectful in communication, and serious about commitment.</p>
<p>Once their families connected, the process moved with measured confidence. There was no pressure to impress with exaggeration. Instead, they focused on what mattered: character, family background, goals, and compatibility in everyday life.</p>
<p>The more they spoke, the clearer it became that both wanted the same type of marriage: peaceful, responsible, and rooted in mutual respect. Their families also felt comfortable with each other almost immediately.</p>
<p>The wedding in Sylhet was a joyful one, but the real success story began before that, when both sides chose honesty over appearance.</p>
HTML,
            ],
            [
                'title' => 'A Dhaka Match That Started With Careful Conversations',
                'location' => 'Dhaka, Bangladesh',
                'married_at' => '2024-05-17',
                'published_at' => '2024-06-01 14:00:00',
                'excerpt' => 'Careful conversations between two thoughtful families helped Fahim and Tasnia turn a serious introduction into a confident marriage decision.',
                'content' => <<<HTML
<p>Fahim and Tasnia were both from Dhaka, yet their paths had never crossed before the introduction. Each had reached a stage in life where they were looking for a mature, family-approved marriage with long-term clarity.</p>
<p>The early conversations were structured and respectful. They discussed education, responsibilities, personal expectations, and how they wanted to build a household. Those discussions created trust quickly.</p>
<p>What stood out most to both families was balance. Neither side rushed, but neither side complicated simple matters. The process remained dignified, and everyone felt heard.</p>
<p>After their nikah, Fahim and Tasnia said the strongest part of their journey was the calm confidence that came from doing things properly from the start.</p>
HTML,
            ],
            [
                'title' => 'Two Families, One Clear Intention',
                'location' => 'Barishal, Bangladesh',
                'married_at' => '2024-06-08',
                'published_at' => '2024-06-22 10:45:00',
                'excerpt' => 'Their journey moved forward smoothly because both families approached the match with sincerity, clarity, and the right intention.',
                'content' => <<<HTML
<p>Imran and Sabiha came from families that believed marriage should begin with honesty and mutual respect. From the first discussion, both sides were clear that they wanted a meaningful match rather than a superficial one.</p>
<p>They spoke about religious practice, family involvement, future living plans, and daily expectations. Each conversation reduced uncertainty and strengthened trust.</p>
<p>What made their story strong was not dramatic romance, but the steady confidence that grew from practical compatibility. Their parents also found comfort in how naturally the discussions progressed.</p>
<p>They were married in Barishal in the presence of family and close well-wishers, and both families remain grateful for a process that stayed simple and sincere.</p>
HTML,
            ],
            [
                'title' => 'A Match Confirmed Through Trust and Transparency',
                'location' => 'Cumilla, Bangladesh',
                'married_at' => '2024-07-11',
                'published_at' => '2024-07-28 13:20:00',
                'excerpt' => 'When nothing was hidden and expectations stayed realistic, Mahmud and Farzana found it easy to move toward marriage with trust.',
                'content' => <<<HTML
<p>Mahmud worked in the private sector and Farzana came from an academically focused family. At first, both wondered whether their lifestyles would align. The answer came through honest and direct conversations.</p>
<p>They discussed responsibilities, routines, and how they each viewed family life after marriage. The more transparent they became, the more comfortable the match felt.</p>
<p>Their families appreciated that no one tried to create a polished but unrealistic picture. That honesty helped everyone make a better decision.</p>
<p>By the time their wedding took place in Cumilla, the trust had already been established. Their story is a reminder that transparency is often the strongest foundation for marriage.</p>
HTML,
            ],
            [
                'title' => 'A Meaningful Beginning After a Modest Introduction',
                'location' => 'Mymensingh, Bangladesh',
                'married_at' => '2024-08-02',
                'published_at' => '2024-08-19 15:10:00',
                'excerpt' => 'Their match began quietly, but strong compatibility and family support made it one of the easiest decisions both sides had made.',
                'content' => <<<HTML
<p>Rafi and Jannat were introduced in a very ordinary way, but the match quickly stood out because of the calm understanding between them. Both valued modesty, family respect, and a stable future more than anything else.</p>
<p>Their conversations were thoughtful and focused. Rather than speaking only about preferences, they discussed responsibilities, emotional support, and how they would handle life together after marriage.</p>
<p>Both families felt reassured by how naturally the discussions progressed. There was no need for repeated uncertainty. The important questions were being answered with maturity.</p>
<p>After they married in Mymensingh, the families described the match as one that felt right from the beginning because it was built on substance, not presentation.</p>
HTML,
            ],
            [
                'title' => 'A Respectful Process That Led to the Right Partner',
                'location' => 'Narayanganj, Bangladesh',
                'married_at' => '2024-09-14',
                'published_at' => '2024-09-30 09:40:00',
                'excerpt' => 'Sakib and Nabila found each other through a process that stayed dignified, respectful, and firmly rooted in family confidence.',
                'content' => <<<HTML
<p>Sakib and Nabila did not want a complicated process. They wanted a respectful introduction, enough time to understand each other, and family involvement at every important stage.</p>
<p>That is exactly what happened. Their families exchanged information carefully, arranged meetings, and allowed space for both of them to reflect seriously before making a decision.</p>
<p>One of the strongest signs of compatibility was how similar their expectations were around everyday married life. They both valued emotional maturity, respectful communication, and a supportive home.</p>
<p>The marriage ceremony in Narayanganj was simple and joyful, and both continue to say that doing things with dignity made the whole journey easier.</p>
HTML,
            ],
            [
                'title' => 'A Calm Match With Strong Family Understanding',
                'location' => 'Gazipur, Bangladesh',
                'married_at' => '2024-10-10',
                'published_at' => '2024-10-26 16:00:00',
                'excerpt' => 'Mutual respect between the two families created a calm environment where the match could grow with confidence.',
                'content' => <<<HTML
<p>Hasan and Mehnaz first came into consideration because their families shared a similar understanding of marriage. Both homes wanted a relationship built on sincerity, education, and good character.</p>
<p>Instead of rushing, they allowed time for careful observation and direct communication. That approach made the process more stable and less emotional in the wrong ways.</p>
<p>As discussions continued, both families found reassurance in the consistency of values on both sides. The match felt balanced, practical, and emotionally safe.</p>
<p>They married in Gazipur and began their life together with the comfort that comes from a well-understood decision, not a hurried one.</p>
HTML,
            ],
            [
                'title' => 'From Initial Hesitation to Complete Confidence',
                'location' => 'Bogura, Bangladesh',
                'married_at' => '2024-11-07',
                'published_at' => '2024-11-21 11:25:00',
                'excerpt' => 'What began with careful hesitation became a strong and confident marriage decision once both sides understood each other properly.',
                'content' => <<<HTML
<p>There was some initial hesitation when Adnan and Lamia were first introduced, mostly because both families wanted to be thorough. That caution turned out to be valuable.</p>
<p>Over time, their conversations showed a clear match in temperament and priorities. They both valued honesty, family responsibility, and a peaceful approach to married life.</p>
<p>The families appreciated that important issues were addressed directly rather than avoided. That gave everyone confidence and removed the uncertainty that often delays good matches.</p>
<p>By the time they married in Bogura, the decision felt solid and well-supported. Their story shows that careful beginnings can still lead to strong certainty.</p>
HTML,
            ],
            [
                'title' => 'A Beautiful Match Rooted in Deen and Family Values',
                'location' => 'Noakhali, Bangladesh',
                'married_at' => '2024-12-13',
                'published_at' => '2025-01-05 10:10:00',
                'excerpt' => 'Their marriage journey succeeded because both chose character, deen, and family values as the main criteria from day one.',
                'content' => <<<HTML
<p>Yasin and Marzia were both clear that marriage should be rooted in deen, character, and family responsibility. They were not searching for perfection. They were searching for the right fit.</p>
<p>The introduction remained formal, respectful, and purposeful. Their conversations focused on life goals, family duties, and what kind of home they hoped to build together.</p>
<p>Both families felt a sense of ease as the process moved forward. The match was not based on impression alone, but on steady confirmation of values and compatibility.</p>
<p>They married in Noakhali and now share their story as an example of how strong marriages often begin with clarity, sincerity, and the willingness to do the process properly.</p>
HTML,
            ],
        ];

        foreach ($stories as $index => $story) {
            $number = $index + 1;
            $sourcePath = public_path('Sonali/st' . $number . '.jpeg');
            $targetPath = 'success-stories/st' . $number . '.jpeg';

            if (is_file($sourcePath)) {
                Storage::disk('public')->put($targetPath, file_get_contents($sourcePath));
            }

            SuccessStory::updateOrCreate(
                ['slug' => Str::slug($story['title'])],
                array_merge($story, [
                    'slug' => Str::slug($story['title']),
                    'feature_image' => is_file($sourcePath) ? $targetPath : null,
                    'is_published' => true,
                ])
            );
        }
    }
}
