<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * SEMENTARA (Phase 3): data contoh Visual Archive. Dihapus di Phase 4.
 * Jenis karya akan disamakan dengan ARCHITECTURE.md saat migrasi dibuat.
 */
class SampleArchive
{
    private const IMAGES = [
        'images/sample/Paula.png',
        'images/sample/Ava.png',
        'images/sample/Hanna.jpg',
    ];

    private const TYPES = ['illustration', 'digital-fashion', 'avatar-styling'];

    /** @return list<string> */
    public static function types(): array
    {
        return self::TYPES;
    }

    /** @return Collection<int, object> */
    public static function items(?string $type = null): Collection
    {
        // [judul, keterangan, kredit, tahun, jenis]
        $rows = [
            ['Face in the glass', 'A portrait study built in layers of reflected light.', 'Sekar Wulandari', 2026, 'illustration'],
            ['Gold buttons', 'A close study of hardware on a tweed jacket.', 'Tomo Hirasawa', 2026, 'digital-fashion'],
            ['Hem and handset', 'A virtual outfit fitted to a moving avatar.', 'Mira Alvarenga', 2026, 'avatar-styling'],
            ['Cream, red, gold', 'Three colours and one decision, drawn for a magazine cover.', 'Sekar Wulandari', 2026, 'illustration'],
            ['The jacket that never creases', 'Cloth simulation tuned until it behaves like tweed.', 'Tomo Hirasawa', 2026, 'digital-fashion'],
            ['Second skin, first look', 'Avatar styling for a first appearance in a shared world.', 'Mira Alvarenga', 2026, 'avatar-styling'],
            ['Telephone box, sunset', 'An interior drawn from memory, then corrected by a photograph.', 'Sekar Wulandari', 2026, 'illustration'],
            ['Pleats in motion', 'Fabric that has to look good mid-step, not only standing still.', 'Tomo Hirasawa', 2026, 'digital-fashion'],
            ['Borrowed wardrobe', 'Styling an avatar entirely from archive pieces.', 'Mira Alvarenga', 2026, 'avatar-styling'],
        ];

        return collect($rows)
            ->map(fn (array $row, int $index) => (object) [
                'title' => $row[0],
                'caption' => $row[1],
                'credit' => $row[2],
                'year' => $row[3],
                'type' => $row[4],
                // Gambar dipilih sebelum difilter, supaya tidak berganti saat filter dipakai.
                'image_url' => asset(self::IMAGES[$index % count(self::IMAGES)]),
                'image_alt' => "Sample artwork titled “{$row[0]}”.",
            ])
            ->when($type, fn (Collection $items) => $items->where('type', $type))
            ->values();
    }
}