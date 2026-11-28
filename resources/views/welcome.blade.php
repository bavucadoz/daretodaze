@extends('layouts.public')

@section('title', 'Uji komponen')

@section('content')
    {{-- SEMENTARA: halaman uji komponen Phase 2. --}}
    <x-issue-cover
        number="001"
        title="A Study in Elegance"
        theme="The art of being classic."
        date="2026-11-01"
        :image="asset('images/issues/issue-001-cover.jpg')"
        alt="Sampul DARETODAZE edisi 001: perempuan bersetelan tweed krem memegang telepon merah di bilik telepon London saat matahari terbenam."
        href="#komponen"
        background="#A50F0A"
        text="#FEFC09"
        accent="#F6F2E9"
    />

    <div class="container">
        <section class="section" id="komponen">
            <h2 class="title">Tombol</h2>
            <div class="button-row">
                <x-button href="#komponen">Baca cerita</x-button>
                <x-button href="#komponen" variant="secondary">Lihat semua edisi</x-button>
                <x-button type="submit">Simpan perubahan</x-button>
            </div>
        </section>

        <section class="section">
            <h2 class="title">Kartu editorial</h2>
            <div class="grid">
                <x-article-card
                    class="lg-7"
                    href="#komponen"
                    :image="asset('images/issues/issue-001-cover.jpg')"
                    alt="Sampul edisi 001"
                    category="Fashion"
                    title="Judul cerita contoh yang cukup panjang untuk dua baris"
                    excerpt="Kutipan singkat yang menjelaskan isi cerita tanpa membocorkan semuanya."
                    author="Nama Penulis"
                    date="12 November 2026"
                />

                <x-article-card
                    class="lg-5"
                    href="#komponen"
                    category="Visual art"
                    title="Kartu tanpa gambar tetap rapi"
                    excerpt="Gambar bersifat opsional, jadi cerita tanpa sampul tetap tampil utuh."
                    author="Nama Penulis"
                    date="10 November 2026"
                />
            </div>
        </section>
    </div>
@endsection