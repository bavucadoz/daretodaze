<?php

namespace App\Support;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * SEMENTARA (Phase 3): data contoh agar halaman publik bisa dibangun sebelum database ada.
 *
 * Bentuk objeknya sengaja meniru model Eloquent di Phase 4
 * ($story->category->name, $story->contributor->name, dst.),
 * sehingga file Blade tidak perlu banyak diubah. Hapus file ini di Phase 4.
 */
class SampleContent
{
    private const ISSUE_IMAGE = 'images/issues/Paula.png';

    private const ISSUE_ALT = 'Cover of DARETODAZE issue 001, A Study in Elegance: a woman in a classic outfit holding a red telephone receiver inside a London telephone box.';

    private const SAMPLE_IMAGES = [
        'images/sample/Paula.png',
        'images/sample/AvA.png',
        'images/sample/Hanna.jpg',
    ];

    private const SAMPLE_CREDIT = 'DARETODAZE Studio (sample)';

    public static function issue(): object
    {
        return (object) [
            'title' => 'A Study in Elegance',
            'slug' => 'a-study-in-elegance',
            'issue_number' => '001',
            'theme' => 'The art of being classic.',
            'published_at' => Carbon::parse('2026-11-01'),
            'cover_url' => asset(self::ISSUE_IMAGE),
            'cover_alt' => self::ISSUE_ALT,
            // Di Phase 4 string ini dibuat oleh model, setelah warna divalidasi.
            'theme_style' => '--issue-bg: #A50F0A; --issue-text: #FEFC09; --issue-accent: #F6F2E9;',
        ];
    }

    /** @return Collection<int, object> */
    public static function categories(): Collection
    {
        return collect([
            ['Fashion', 'fashion'],
            ['Digital fashion', 'digital-fashion'],
            ['Visual art', 'visual-art'],
            ['Culture', 'culture'],
            ['Digital culture', 'digital-culture'],
        ])->map(fn (array $row) => (object) ['name' => $row[0], 'slug' => $row[1]])->values();
    }

    /** @return Collection<int, object> */
    public static function allStories(): Collection
    {
        $issue = self::issue();
        $categories = self::categories()->keyBy('slug');

        $authors = [
            'mira' => (object) ['name' => 'Mira Alvarenga'],
            'tomo' => (object) ['name' => 'Tomo Hirasawa'],
            'sekar' => (object) ['name' => 'Sekar Wulandari'],
        ];

        // [judul, slug, kutipan, kategori, penulis, tanggal, bergambar?]
        $rows = [
            ['A Call to Elegance', 'a-call-to-elegance', 'A woman, a moment, a timeless story: on dressing classic while everything online moves fast.', 'fashion', 'mira', '2026-11-02', true],
            ['Well, Hello, Darling: The Art of Being Classic', 'well-hello-darling', 'Cream tweed, gold buttons and a red payphone. Why the oldest silhouettes keep returning.', 'fashion', 'sekar', '2026-11-04', true],
            ['Avatars Learn to Tailor', 'avatars-learn-to-tailor', 'Digital wardrobes are borrowing the discipline of the atelier, one seam at a time.', 'digital-fashion', 'tomo', '2026-11-06', true],
            ['Notes on Wearing Red', 'notes-on-wearing-red', 'A colour that refuses to be background.', 'visual-art', 'sekar', '2026-11-08', false],
            ['The Last Telephone Box', 'the-last-telephone-box', 'Street furniture as set design: how obsolete objects become the most modern props.', 'culture', 'mira', '2026-11-09', false],
            ['Who Owns a Silhouette?', 'who-owns-a-silhouette', 'Copying, citing and credit in the age of the screenshot.', 'digital-culture', 'tomo', '2026-11-10', false],
            ['Tweed After Midnight', 'tweed-after-midnight', 'Evening wear borrows from the daytime wardrobe, and nobody seems to mind.', 'fashion', 'mira', '2026-10-30', true],
            ['A Dress Without a Hem', 'a-dress-without-a-hem', 'A garment that cannot fray, tear or wear out still has to be convincing.', 'digital-fashion', 'tomo', '2026-10-27', true],
            ['The Gold Button Question', 'the-gold-button-question', 'Small hardware, large opinions: the case for decoration that does a job.', 'fashion', 'sekar', '2026-10-24', false],
            ['Painting With Light, Rendering With Math', 'painting-with-light', 'Illustrators who work in software are rediscovering the studio.', 'visual-art', 'tomo', '2026-10-21', true],
            ['Why Nostalgia Sells', 'why-nostalgia-sells', 'The past is a very good stylist, and it never asks for credit.', 'culture', 'mira', '2026-10-18', false],
            ['The Profile Picture as Portrait', 'profile-picture-as-portrait', 'A thumbnail is the smallest cover you will ever art-direct.', 'digital-culture', 'sekar', '2026-10-15', true],
            ['Slow Looking at Fast Fashion', 'slow-looking-at-fast-fashion', 'What changes when you study a trend for an hour instead of a second.', 'fashion', 'mira', '2026-10-12', false],
            ['Avatar Etiquette', 'avatar-etiquette', 'Unwritten rules for meeting, complimenting and dressing alongside other people online.', 'digital-culture', 'tomo', '2026-10-09', false],
        ];

        $imageCount = 0;

        return collect($rows)->map(function (array $row) use ($issue, $categories, $authors, &$imageCount) {
            $image = null;

            if ($row[6]) {
                $image = self::SAMPLE_IMAGES[$imageCount % count(self::SAMPLE_IMAGES)];
                $imageCount++;
            }

            return (object) [
                'title' => $row[0],
                'slug' => $row[1],
                'excerpt' => $row[2],
                'category' => $categories[$row[3]],
                'contributor' => $authors[$row[4]],
                'issue' => $issue,
                'published_at' => Carbon::parse($row[5]),
                'cover_url' => $image ? asset($image) : null,
                'cover_alt' => $image ? "Cover-style illustration for “{$row[0]}”." : '',
                'cover_credit' => self::SAMPLE_CREDIT,
                'body' => self::body($row[0]),
            ];
        });
    }

    public static function findStory(string $slug): ?object
    {
        return self::allStories()->firstWhere('slug', $slug);
    }

    /** Cerita lain: kategori yang sama lebih dulu, lalu yang terbaru. */
    public static function relatedTo(object $story, int $limit = 3): Collection
    {
        $others = self::allStories()
            ->reject(fn (object $item) => $item->slug === $story->slug)
            ->sortByDesc(fn (object $item) => $item->published_at->timestamp);

        $sameCategory = $others->filter(fn (object $item) => $item->category->slug === $story->category->slug);
        $rest = $others->reject(fn (object $item) => $item->category->slug === $story->category->slug);

        return $sameCategory->concat($rest)->take($limit)->values();
    }

    /** Enam cerita pertama, dipakai beranda. */
    public static function stories(): Collection
    {
        return self::allStories()->take(6)->values();
    }

    /**
     * Meniru query Phase 6: hanya cerita terbit, urut terbaru, filter kategori,
     * pencarian judul/kutipan, lalu dipaginasi.
     */
    public static function paginateStories(?string $categorySlug, ?string $search, int $perPage = 9): LengthAwarePaginator
    {
        $needle = $search ? Str::lower($search) : null;

        $items = self::allStories()
            ->sortByDesc(fn (object $story) => $story->published_at->timestamp)
            ->when($categorySlug, fn (Collection $stories) => $stories->filter(
                fn (object $story) => $story->category->slug === $categorySlug
            ))
            ->when($needle, fn (Collection $stories) => $stories->filter(
                fn (object $story) => Str::contains(Str::lower($story->title . ' ' . $story->excerpt), $needle)
            ))
            ->values();

        $page = Paginator::resolveCurrentPage();

        return new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => Paginator::resolveCurrentPath()],
        );
    }

    /** @return Collection<int, object> */
    public static function archiveItems(): Collection
    {
        $item = fn (string $title, string $credit, string $image) => (object) [
            'title' => $title,
            'credit' => $credit,
            'image_url' => asset($image),
            'image_alt' => "Sample illustration titled “{$title}”.",
        ];

        return collect([
            $item('Face in the glass', 'Sekar Wulandari', self::SAMPLE_IMAGES[0]),
            $item('Gold buttons', 'Tomo Hirasawa', self::SAMPLE_IMAGES[1]),
            $item('Hem and handset', 'Mira Alvarenga', self::SAMPLE_IMAGES[2]),
        ]);
    }

    /** Isi contoh dalam Markdown. Cerita sungguhan ditulis lewat panel admin (Phase 5). */
    private static function body(string $title): string
    {
        return <<<MD
        There is a moment, just before a look is photographed, when everyone in the room stops talking. The jacket sits right, the light holds, and for a second a decision made weeks earlier finally makes sense.

        In “{$title}”, that second is the subject. Not the garment alone, and not the image alone, but the small negotiation between the two.

        ## What the camera keeps

        A silhouette has to survive being shrunk to the size of a thumbnail, and then it has to survive being looked at for an hour. Those are different tests, and the pieces that pass both tend to be the quiet ones: a clean line, a confident colour, one detail worth a second look.

        > The best looks do not ask for attention. They simply refuse to be ignored.

        ## Credit where it is due

        Every image in this issue was made by someone, and their name belongs next to the work. That is not a courtesy. It is how a magazine tells its readers who to follow next.

        *This is sample text for development. Real stories are written in the admin panel.*
        MD;
    }
}