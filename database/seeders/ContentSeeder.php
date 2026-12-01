<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Article;
use App\Models\Author;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Subscriber;
use App\Models\Tag;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    private const HEADLINES = [
        'Local' => [
            'City council approves new bus route linking suburbs to the town centre',
            'Heavy rains prompt flood alert in low-lying areas',
            'Community clean-up drive collects two tonnes of waste',
            'Weekend market returns with extended opening hours',
        ],
        'Business' => [
            'Small businesses embrace digital payments as adoption climbs',
            'Local exporters report strong demand for handmade goods',
            'New co-working space opens to support young entrepreneurs',
            'Fuel and food prices stay steady, analysts say',
        ],
        'Technology' => [
            'Startup unveils low-cost app to track public bus arrivals',
            'Schools introduce coding clubs for students',
            'Experts urge stronger passwords ahead of the festive season',
            'Open-source community hosts its biggest meetup yet',
        ],
        'Sports' => [
            'Under-19 cricket team reaches the regional final',
            'Volleyball league opens with a thrilling five-set match',
            'Young sprinter breaks district record at athletics meet',
            'Football academy offers free weekend training for juniors',
        ],
        'Entertainment' => [
            'Independent film festival announces its opening lineup',
            'Traditional dance troupe prepares for international tour',
            'Local musicians release collaborative charity album',
            'Theatre group stages a sold-out new play',
        ],
        'Education' => [
            'University opens applications for new scholarship programme',
            'Teachers trained in digital classroom tools',
            'Library extends opening hours during exam season',
            'Students showcase science projects at annual fair',
        ],
    ];

    public function run(): void
    {
        $categories = collect(array_keys(self::HEADLINES))->mapWithKeys(
            fn (string $name) => [$name => Category::create(['name' => $name, 'slug' => Str::slug($name)])]
        );

        $tags = collect(['Community', 'Economy', 'Startups', 'Schools', 'Cricket', 'Festival', 'Health', 'Environment', 'Culture'])
            ->map(fn (string $name) => Tag::create(['name' => $name, 'slug' => Str::slug($name)]));

        $authors = Author::factory()->count(5)->create();
        $users = User::where('role', Role::User->value)->get();

        foreach (self::HEADLINES as $categoryName => $titles) {
            foreach ($titles as $title) {
                $article = Article::factory()->create([
                    'category_id' => $categories[$categoryName]->id,
                    'author_id' => $authors->random()->id,
                    'title' => $title,
                    'slug' => Str::slug($title),
                    'views' => random_int(50, 5000),
                ]);

                $article->tags()->sync($tags->random(random_int(1, 3))->pluck('id'));
            }
        }

        $this->addSpecialArticles($categories, $authors);
        $this->addDailyViews();
        $this->addComments($users);
        $this->addMedia();
        $this->addMisc();
    }

    private function addDailyViews(): void
    {
        $rows = [];

        Article::published()->select('id')->get()->each(function (Article $article) use (&$rows): void {
            foreach (range(0, 6) as $daysAgo) {
                $rows[] = [
                    'article_id' => $article->id,
                    'date' => now()->subDays($daysAgo)->toDateString(),
                    'count' => (($article->id + $daysAgo) % 10) + 1,
                ];
            }
        });

        if ($rows !== []) {
            DB::table('article_daily_views')->upsert(
                $rows,
                ['article_id', 'date'],
                ['count'],
            );
        }
    }

    private function addSpecialArticles(Collection $categories, Collection $authors): void
    {
        Article::whereIn('id', Article::inRandomOrder()->limit(4)->pluck('id'))->update(['is_featured' => true]);
        Article::whereIn('id', Article::latest('published_at')->limit(3)->pluck('id'))->update(['is_breaking' => true]);

        // Draft + scheduled: public la theriya koodaadhu (demo + test ku)
        $authorId = $authors->first()->id;
        Article::factory()->draft()->create(['category_id' => $categories['Local']->id, 'author_id' => $authorId]);
        Article::factory()->scheduled()->create(['category_id' => $categories['Sports']->id, 'author_id' => $authorId]);
    }

    private function addComments(Collection $users): void
    {
        Article::published()->inRandomOrder()->limit(15)->get()->each(function (Article $article) use ($users) {
            Comment::factory()->count(random_int(1, 3))->create([
                'article_id' => $article->id,
                'user_id' => $users->random()->id,
            ]);
        });

        Comment::factory()->pending()->create([
            'article_id' => Article::published()->value('id'),
            'user_id' => $users->first()->id,
        ]);
    }

    private function addMedia(): void
    {
        $videos = [
            'Big Buck Bunny (open movie)' => 'aqz-KE-bpKQ',
            'Sintel (open movie)' => 'eRsGyueVLvQ',
            'Tears of Steel (open movie)' => 'R6MlUcmOul8',
            'Elephants Dream (open movie)' => 'TLkA0RELQ1g',
        ];

        foreach ($videos as $title => $youtubeId) {
            Video::create(['title' => $title, 'youtube_id' => $youtubeId]);
        }

        foreach (range(1, 8) as $i) {
            GalleryItem::create([
                'title' => "Gallery photo $i",
                'image' => "https://picsum.photos/seed/gallery-$i/1200/800",
            ]);
        }

        Article::published()->limit(3)->get()->each(function (Article $article) {
            foreach (range(1, 3) as $i) {
                GalleryItem::create([
                    'article_id' => $article->id,
                    'image' => "https://picsum.photos/seed/{$article->slug}-$i/1200/800",
                    'caption' => "Photo $i",
                ]);
            }
        });
    }

    private function addMisc(): void
    {
        Banner::create(['title' => 'Top banner', 'image' => 'https://picsum.photos/seed/banner-top/1200/200', 'link' => '#', 'position' => 'top']);
        Banner::create(['title' => 'Sidebar banner', 'image' => 'https://picsum.photos/seed/banner-side/300/250', 'link' => '#', 'position' => 'sidebar']);

        foreach (['reader1@example.com', 'reader2@example.com', 'reader3@example.com'] as $email) {
            Subscriber::create(['email' => $email]);
        }

        ContactMessage::create(['name' => 'Nimal', 'email' => 'nimal@example.com', 'subject' => 'Advertising', 'message' => 'How can I advertise on your website?']);
        ContactMessage::create(['name' => 'Kavitha', 'email' => 'kavitha@example.com', 'subject' => 'Story tip', 'message' => 'There is a community event this Saturday worth covering.']);
    }
}
