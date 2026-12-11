<x-layout :title="$barang->nama" active="cari">
    @php $hilang = $barang->isHilang(); @endphp
    <nav class="breadcrumb" aria-label="Jejak halaman">
        <a href="{{ route('barang.cari', $hilang ? ['jenis' => 'Hilang'] : []) }}"><x-icon name="arrow-left" :size="16" /> Cari Barang</a> / {{ $barang->nama }}
    </nav>

    <div class="detail-layout">
        <div class="stack">
            <x-item-photo :kategori="$barang->kategori" :large="true" />
            <div>
                <x-status-badge :status="$hilang ? 'Dicari' : ($sudahDiklaim ? 'Sudah diklaim' : 'Dapat diklaim')" />
                <h1 style="margin-top: var(--space-2)">{{ $barang->nama }}</h1>
                <p class="text-muted">{{ $barang->ciri }}</p>
            </div>
            <dl class="card info-list">
                <div><span class="icon-bubble"><x-icon name="tag" /></span><div><dt>Kategori</dt><dd>{{ $barang->kategori }}</dd></div></div>
                <div><span class="icon-bubble"><x-icon name="pin" /></span><div><dt>{{ $hilang ? 'Hilang di' : 'Ditemukan di' }}</dt><dd>{{ $barang->lokasi }}</dd></div></div>
                <div><span class="icon-bubble"><x-icon name="calendar" /></span><div><dt>{{ $hilang ? 'Tanggal hilang' : 'Tanggal ditemukan' }}</dt><dd>{{ $barang->tanggal->translatedFormat('d F Y') }}</dd></div></div>
                @unless ($hilang)
                    <div><span class="icon-bubble icon-bubble--accent"><x-icon name="lock" /></span><div><dt>Tempat penitipan</dt><dd class="text-muted" style="font-weight: 400">Ditampilkan setelah klaim disetujui</dd></div></div>
                @endunless
            </dl>
            <x-alert type="warning">
                {{ $hilang ? 'Ciri rahasia disembunyikan agar petugas dapat mencocokkan laporan temuan dengan benar.' : 'Ciri rahasia disembunyikan untuk verifikasi klaim oleh petugas.' }}
            </x-alert>
        </div>

        @if ($hilang)
            <section class="card card--accent sticky-panel" aria-labelledby="judul-temuan">
                <h2 id="judul-temuan">Menemukan barang ini?</h2>
                <ol class="mini-steps" aria-label="Langkah pelaporan temuan">
                    <li class="is-current">1. Lapor temuan</li><li>2. Diperiksa petugas</li><li>3. Dikembalikan</li>
                </ol>
                <p class="text-muted">Jika kamu menemukan barang dengan ciri di samping, laporkan sebagai barang temuan atau titipkan di pos satpam kampus agar petugas dapat mencocokkannya dengan pemiliknya.</p>
                @auth
                    <x-button variant="accent" :href="route('laporan.create', ['jenis' => 'Temuan'])" block>
                        <x-icon name="plus" :size="18" /> Laporkan Temuan
                    </x-button>
                @else
                    <x-button :href="route('login')" block>
                        <x-icon name="user" :size="18" /> Masuk untuk melaporkan temuan
                    </x-button>
                    <p class="caption" style="margin-top: var(--space-3)">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
                @endauth
            </section>
        @else
            <section class="card card--accent sticky-panel" aria-labelledby="judul-klaim">
                <h2 id="judul-klaim">Ajukan Klaim</h2>
                <ol class="mini-steps" aria-label="Langkah klaim">
                    <li class="is-current">1. Isi bukti</li><li>2. Diperiksa petugas</li><li>3. Ambil barang</li>
                </ol>
                @if ($sudahDiklaim)
                    <x-alert type="danger">Barang sudah diklaim. Klaim baru tidak dapat diajukan.</x-alert>
                    <x-button :disabled="true" block>Barang sudah diklaim</x-button>
                @elseif (! auth()->check())
                    <p class="text-muted">Masuk dulu untuk mengajukan klaim, agar klaimmu tercatat atas nama akunmu dan statusnya bisa dipantau.</p>
                    <x-button :href="route('login')" block><x-icon name="user" :size="18" /> Masuk untuk mengajukan klaim</x-button>
                    <p class="caption" style="margin-top: var(--space-3)">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
                @elseif (auth()->user()->cannot('create', \App\Models\Claim::class))
                    <x-alert type="warning">Akun petugas tidak dapat mengajukan klaim. Klaim ditinjau dari menu Laporan dan Klaim.</x-alert>
                @else
                    <p class="text-muted">Jelaskan ciri yang hanya diketahui pemilik barang. Semakin spesifik, semakin cepat petugas memutuskan.</p>
                    @if ($errors->any())
                        <x-alert type="danger" role="alert">Periksa kembali isian yang ditandai merah.</x-alert>
                    @endif
                    <form method="POST" action="{{ route('klaim.store', $barang) }}" novalidate>
                        @csrf
                        <x-form-field name="bukti" label="Ciri pembuktian" type="textarea" required
                            placeholder="Contoh: isi dompet, bekas goresan, foto di kartu" hint="Minimal 10 karakter." />
                        <x-form-field name="catatan" label="Catatan tambahan (opsional)" type="textarea" :rows="2" />
                        <div class="actions">
                            <x-button type="submit">Kirim Klaim</x-button>
                            <x-button variant="secondary" :href="route('barang.cari')">Batal</x-button>
                        </div>
                    </form>
                @endif
            </section>
        @endif
    </div>
</x-layout>
