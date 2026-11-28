<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * SEMENTARA (Phase 3): data contoh agar halaman publik bisa dibangun sebelum database ada.
 *
 * Bentuk objeknya sengaja meniru model Eloquent di Phase 4
 * ($story->category->name, $story->contributor->name, dst.),
 * sehingga file Blade tidak perlu banyak diubah. Hapus file ini di Phase 4.
 */
class SampleContent
{
    private const IMAGE = 'images/issues/issue-001-cover.jpg';

    private const ALT = 'Cover of DARETODAZE issue 001: a woman in a cream tweed jacket holds a red payphone inside a London telephone box at sunset.';

    public static function issue(): object
    {
        return (object) [
            'title' => 'A Study in Elegance',
            'slug' => 'a-study-in-elegance',
            'issue_number' => '001',
            'theme' => 'The art of being classic.',
            'published_at' => Carbon::parse('2026-11-01'),
            'cover_url' => asset(self::IMAGE),
            'cover_alt' => self::ALT,
            // Di Phase 4 string ini dibuat oleh model, setelah warna divalidasi.
            'theme_style' => '--issue-bg: #A50F0A; --issue-text: #FEFC09; --issue-accent: #F6F2E9;',
        ];
    }

    /** @return Collection<int, object> */
    public static function stories(): Collection
    {
        $issue = self::issue();

        $mira = (object) ['name' => 'Matthew Samodera'];
        $tomo = (object) ['name' => 'Bayu Samodera'];
        $sekar = (object) ['name' => 'Arya Samodera'];

        $story = fn (string $title, string $slug, string $excerpt, string $category, object $author, string $date, bool $withImage = true) => (object) [
            'title' => $title,
            'slug' => $slug,
            'excerpt' => $excerpt,
            'category' => (object) ['name' => $category],
            'contributor' => $author,
            'issue' => $issue,
            'published_at' => Carbon::parse($date),
            'cover_url' => $withImage ? asset(self::IMAGE) : null,
            'cover_alt' => $withImage ? self::ALT : '',
        ];

        return collect([
            $story(
                'A Call to Elegance',
                'a-call-to-elegance',
                'A woman, a moment, a timeless story: on dressing classic while everything online moves fast.',
                'Fashion', $mira, '2026-11-02',
            ),
            $story(
                'Well, Hello, Darling: The Art of Being Classic',
                'well-hello-darling',
                'Cream tweed, gold buttons and a red payphone. Why the oldest silhouettes keep returning.',
                'Fashion', $sekar, '2026-11-04',
            ),
            $story(
                'Avatars Learn to Tailor',
                'avatars-learn-to-tailor',
                'Digital wardrobes are borrowing the discipline of the atelier, one seam at a time.',
                'Digital fashion', $tomo, '2026-11-06',
            ),
            $story(
                'Notes on Wearing Red',
                'notes-on-wearing-red',
                'A colour that refuses to be background.',
                'Visual art', $sekar, '2026-11-08', false,
            ),
            $story(
                'The Last Telephone Box',
                'the-last-telephone-box',
                'Street furniture as set design: how obsolete objects become the most modern props.',
                'Culture', $mira, '2026-11-09', false,
            ),
            $story(
                'Who Owns a Silhouette?',
                'who-owns-a-silhouette',
                'Copying, citing and credit in the age of the screenshot.',
                'Digital culture', $tomo, '2026-11-10', false,
            ),
        ]);
    }

    /** @return Collection<int, object> */
    public static function archiveItems(): Collection
    {
        $item = fn (string $title, string $credit, string $ratio, string $focus) => (object) [
            'title' => $title,
            'credit' => $credit,
            'image_url' => asset(self::IMAGE),
            'image_alt' => 'Detail from the issue 001 cover.',
            // Hanya untuk contoh: memotong foto cover di bagian berbeda.
            'ratio' => $ratio,
            'focus' => $focus,
        ];

        return collect([
            $item('Face in the glass', 'Sekar Wulandari', '3 / 2', '50% 30%'),
            $item('Gold buttons', 'Tomo Hirasawa', '3 / 2', '50% 58%'),
            $item('Hem and handset', 'Mira Alvarenga', '1 / 1', '50% 78%'),
        ]);
    }
}