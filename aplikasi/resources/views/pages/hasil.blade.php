<x-layout title="Hasil Pencarian" active="cari">
    <div class="page-head">
        <h1>Hasil pencarian</h1>
        <p role="status">
            <strong>{{ count($hasil) }}</strong>
            @if ($jenis === 'Hilang')
                laporan barang hilang ditemukan. Jika kamu menemukannya, laporkan sebagai temuan.
            @else
                barang ditemukan. Barang yang masih bisa diklaim ditampilkan lebih dulu.
            @endif
        </p>
    </div>

    <div class="actions" style="margin-top: 0; margin-bottom: var(--space-5)">
        <x-button :variant="$jenis === 'Temuan' ? 'primary' : 'secondary'"
            :href="route('barang.cari', array_merge($filter, ['jenis' => 'Temuan']))">
            Barang Temuan
        </x-button>
        <x-button :variant="$jenis === 'Hilang' ? 'primary' : 'secondary'"
            :href="route('barang.cari', array_merge($filter, ['jenis' => 'Hilang']))">
            Barang Hilang
        </x-button>
    </div>

    @if ($filter)
        <div class="chips" aria-label="Filter aktif">
            @foreach ($filter as $kunci => $nilai)
                <span class="chip"><x-icon name="tag" :size="14" />{{ ['q' => 'Kata kunci', 'kategori' => 'Kategori', 'lokasi' => 'Lokasi', 'sejak' => 'Sejak'][$kunci] }}: {{ $nilai }}</span>
            @endforeach
            <a href="{{ route('barang.cari', $jenis === 'Hilang' ? ['jenis' => 'Hilang'] : []) }}">Hapus filter</a>
        </div>
    @endif

    @if (count($hasil) === 0)
        <x-empty-state title="Tidak ada barang yang cocok" text="Coba ubah kata kunci atau kurangi filter. Kamu juga bisa membuat laporan kehilangan agar petugas ikut mencarikan.">
            <x-button :href="route('barang.cari', $jenis === 'Hilang' ? ['jenis' => 'Hilang'] : [])">Hapus filter</x-button>
            <x-button variant="secondary" :href="route('laporan.create', ['jenis' => 'Hilang'])">Lapor Kehilangan</x-button>
        </x-empty-state>
    @else
        <div class="grid grid--3">
            @foreach ($hasil as $item)
                <x-item-card :item="$item" />
            @endforeach
        </div>
        <p class="section"><a href="{{ route('beranda') }}"><x-icon name="arrow-left" :size="16" /> Ubah pencarian</a></p>
    @endif
</x-layout>
