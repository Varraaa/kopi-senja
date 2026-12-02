@extends('layouts.sidebar')

@section('title', 'Point of Sale (POS) / Buat Pesanan')

@section('content')
    <div class="max-w-7xl mx-auto space-y-6">

        <!-- Header -->
        <div
            class="bg-white p-5 rounded-2xl border border-gray-200/90 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Buat Pesanan</h1>
                <p class="text-sm text-gray-500 mt-0.5">Pilih menu aktif, tentukan nomor meja, dan catat metode pembayaran
                    pelanggan.</p>
            </div>
            <div
                class="inline-flex items-center gap-3 bg-gray-50 border border-gray-200 px-4 py-2 rounded-xl self-start md:self-auto">
                <span class="text-lg font-bold text-gray-700">#</span>
                <div>
                    <p class="text-[10px] font-semibold tracking-wider text-gray-400 uppercase">Nomor Pesanan Berikutnya</p>
                    <p class="text-sm font-bold text-gray-900">{{ $nomorBerikutnya }}</p>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Grid Utama -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Katalog Menu -->
            <div class="lg:col-span-7 space-y-4">
                <div
                    class="bg-white p-3 rounded-2xl border border-gray-200/90 shadow-2xs flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <input type="search" id="cariMenu" placeholder="Cari nama menu kopi atau makanan..."
                        class="flex-1 px-3.5 py-2 text-xs text-gray-900 bg-gray-50 border border-gray-200 rounded-xl focus:ring-gray-800 focus:border-gray-800">
                    <div class="inline-flex bg-gray-100 p-1 rounded-xl text-xs font-medium self-start sm:self-auto"
                        id="tabFilterMenu">
                        @foreach (['semua' => 'Semua Menu', 'tersedia' => 'Tersedia', 'habis' => 'Habis'] as $key => $label)
                            <button type="button" data-filter="{{ $key }}"
                                class="tab-btn px-3 py-1.5 rounded-lg transition cursor-pointer {{ $key === 'semua' ? 'bg-white text-gray-900 font-semibold shadow-2xs' : 'text-gray-500 hover:text-gray-900' }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    @forelse($menus as $menu)
                        <div class="kartu-menu rounded-2xl border p-4 flex flex-col justify-between transition {{ $menu->bisa_dipesan ? 'bg-white border-gray-200/90 shadow-2xs hover:border-gray-300' : 'bg-gray-100/80 border-gray-200/70 opacity-75' }}"
                            data-nama="{{ strtolower($menu->nama) }}"
                            data-status="{{ $menu->bisa_dipesan ? 'tersedia' : 'habis' }}">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-2.5">
                                    <span
                                        class="text-[11px] font-medium px-2 py-0.5 rounded-md {{ $menu->bisa_dipesan ? 'bg-gray-100 text-gray-700' : 'bg-gray-200 text-gray-500' }}">
                                        {{ $menu->resep->isEmpty() ? 'Tanpa Resep' : $menu->kategori ?? 'Menu Kafe' }}
                                    </span>
                                    @unless ($menu->bisa_dipesan)
                                        <span
                                            class="text-[11px] font-medium px-2 py-0.5 rounded-md bg-gray-200 text-gray-500">{{ $menu->status_label }}</span>
                                    @endunless
                                </div>
                                <h3
                                    class="text-sm font-bold {{ $menu->bisa_dipesan ? 'text-gray-900' : 'text-gray-400' }}">
                                    {{ $menu->nama }}</h3>
                                <p
                                    class="text-xs font-medium mt-1 {{ $menu->bisa_dipesan ? 'text-gray-600' : 'text-gray-400' }}">
                                    Rp{{ number_format($menu->hargaJual, 0, ',', '.') }}</p>
                            </div>

                            <div class="mt-4">
                                @if ($menu->bisa_dipesan && $menu->kategori === 'Minuman')
                                    <select id="ukuran-{{ $menu->id_menu }}"
                                        class="w-full mb-2 px-2 py-1.5 text-xs bg-gray-50 border border-gray-200 rounded-xl">
                                        <option value="Reguler">Reguler</option>
                                        <option value="Large">Large (+Rp5.000)</option>
                                    </select>
                                @endif
                                @if ($menu->bisa_dipesan)
                                    <button type="button"
                                        onclick="tambahItem({{ $menu->id_menu }}, {{ \Illuminate\Support\Js::from($menu->nama) }}, {{ $menu->hargaJual }}, {{ \Illuminate\Support\Js::from($menu->kategori) }})"
                                        class="w-full py-2 px-3 bg-gray-900 hover:bg-gray-800 text-white text-xs font-semibold rounded-xl transition cursor-pointer">
                                        + Tambah
                                    </button>
                                @else
                                    <button type="button" disabled
                                        class="w-full py-2 px-3 bg-gray-200/80 text-gray-400 text-xs font-semibold rounded-xl cursor-not-allowed">
                                        {{ $menu->aktif ? 'Habis' : 'Tidak Tersedia' }}
                                    </button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div
                            class="col-span-full bg-white p-8 rounded-2xl border border-dashed border-gray-300 text-center text-xs text-gray-400">
                            Belum ada daftar menu di database.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Rincian Pesanan -->
            <form action="{{ route('kasir.pesanan.store') }}" method="POST"
                class="lg:col-span-5 bg-white p-5 rounded-2xl border border-gray-200/90 shadow-2xs space-y-4">
                @csrf
                <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                    <h2 class="text-base font-bold text-gray-900">Rincian Pesanan {{ $nomorSingkat }}</h2>
                    <span id="badgeMeja" class="bg-gray-100 text-gray-700 text-xs font-semibold px-2.5 py-1 rounded-lg">Meja
                        {{ old('nomorMeja', 1) }}</span>
                </div>

                <!-- Nomor Meja -->
                <div>
                    <div class="flex justify-between mb-1.5 text-xs">
                        <span class="font-semibold text-gray-800">Pilih Nomor Meja</span>
                        <span class="text-[11px] text-gray-400">Meja 1&ndash;10</span>
                    </div>
                    <input type="hidden" name="nomorMeja" id="inputMeja" value="{{ old('nomorMeja', 1) }}">
                    <div class="grid grid-cols-5 gap-1.5">
                        @for ($m = 1; $m <= 10; $m++)
                            <button type="button" data-meja="{{ $m }}"
                                class="btn-meja py-1.5 rounded-xl border text-xs font-semibold transition cursor-pointer {{ (int) old('nomorMeja', 1) === $m ? 'bg-gray-900 text-white border-gray-900' : 'bg-gray-50 text-gray-700 border-gray-200 hover:bg-gray-100' }}">
                                {{ $m }}
                            </button>
                        @endfor
                    </div>
                </div>

                <!-- Metode Pembayaran -->
                <div>
                    <label class="block text-xs font-semibold text-gray-800 mb-1.5">Metode Pembayaran</label>
                    <input type="hidden" name="metodeBayar" id="inputMetode" value="{{ old('metodeBayar', 'Tunai') }}">
                    <div class="grid grid-cols-2 gap-1.5 p-1 bg-gray-100 rounded-xl border border-gray-200/80">
                        @foreach (['Tunai', 'QRIS'] as $metode)
                            <button type="button" data-metode="{{ $metode }}"
                                class="btn-metode py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer {{ old('metodeBayar', 'Tunai') === $metode ? 'bg-white text-gray-900 shadow-2xs' : 'text-gray-500 hover:text-gray-900' }}">
                                {{ $metode }}
                            </button>
                        @endforeach
                    </div>
                    <p class="mt-1 text-[11px] text-gray-400">Hanya dicatat penerimaan uang terjadi di luar sistem.</p>
                </div>

                <!-- Daftar Item -->
                <div>
                    <div class="flex justify-between mb-1.5">
                        <span class="text-[11px] font-semibold tracking-wider text-gray-400 uppercase">Daftar Item</span>
                        <span id="jmlMenu" class="text-xs font-semibold text-gray-700">0 Menu</span>
                    </div>
                    <div id="listKeranjang" class="space-y-2 max-h-64 overflow-y-auto"></div>
                    <div id="hiddenKeranjang"></div>
                </div>

                <!-- Ringkasan Harga -->
                <div class="bg-gray-50 p-3.5 rounded-xl border border-gray-200/80 space-y-2 text-xs">
                    <div class="flex justify-between text-gray-600"><span>Subtotal</span><span id="tSub"
                            class="font-semibold text-gray-900">Rp0</span></div>
                    <div id="barisDiskon" class="hidden justify-between text-emerald-700"><span>Diskon Happy Hour (Minuman
                            20%)</span><span id="tDiskon" class="font-semibold">-Rp0</span></div>
                    <div class="flex justify-between text-gray-600"><span>Biaya Layanan (Service 5%)</span><span
                            id="tSrv" class="font-semibold text-gray-900">Rp0</span></div>
                    <div class="flex justify-between text-gray-600 pb-2 border-b border-gray-200/80">
                        <span>Pajak Restoran (PB1 10%)</span><span id="tPjk"
                            class="font-semibold text-gray-900">Rp0</span>
                    </div>
                    <div class="flex justify-between items-center pt-0.5">
                        <span class="text-sm font-bold text-gray-900">Total Tagihan</span>
                        <span id="tTot" class="text-lg font-bold text-gray-900">Rp0</span>
                    </div>
                </div>

                <div class="space-y-2">
                    <button type="submit" id="btnSimpan" disabled
                        class="w-full py-2.5 px-4 bg-gray-900 hover:bg-gray-800 disabled:bg-gray-300 disabled:cursor-not-allowed text-white text-sm font-semibold rounded-xl transition cursor-pointer">
                        Simpan Pesanan
                    </button>
                    <button type="button" onclick="keranjang={};render()"
                        class="w-full text-center text-xs font-medium text-gray-500 hover:text-gray-800 py-1 cursor-pointer">
                        Batal / Reset Pesanan
                    </button>
                </div>
            </form>
        </div>

        <!-- Alert Validasi Stok Kurang (butir inti 4) -->
        @if (session('stok_kurang'))
            <div id="statusTransaksi" class="bg-white p-5 rounded-2xl border border-red-200 shadow-2xs space-y-4">
                <div class="flex justify-between items-center">
                    <h3 class="text-sm font-bold text-gray-900">Kondisi Stok Kurang</h3>
                    <span class="bg-red-50 text-red-600 text-xs font-semibold px-2.5 py-0.5 rounded-md">Ditolak</span>
                </div>
                <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700">
                    <p class="font-bold">Pesanan Ditolak: Stok Bahan Tidak Cukup</p>
                    <p class="text-[11px] mt-0.5">Kebutuhan bahan baku melebihi stok tersedia di outlet saat ini.</p>
                </div>
                <div class="overflow-x-auto rounded-xl border border-gray-200">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-gray-100 text-[11px] font-semibold text-gray-600 uppercase">
                            <tr>
                                <th class="px-3 py-2">Bahan Baku</th>
                                <th class="px-3 py-2 text-right">Butuh</th>
                                <th class="px-3 py-2 text-right">Sedia</th>
                                <th class="px-3 py-2 text-right text-red-600">Kurang</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            {{-- (butir inti 4) --}}
                            @foreach (session('stok_kurang') as $k)
                                <tr>
                                    <td class="px-3 py-2 font-semibold text-gray-900">{{ $k['nama'] }}</td>
                                    <td class="px-3 py-2 text-right">{{ number_format($k['dibutuhkan'], 0, ',', '.') }}
                                        {{ $k['satuan'] }}</td>
                                    <td class="px-3 py-2 text-right">{{ number_format($k['tersedia'], 0, ',', '.') }}
                                        {{ $k['satuan'] }}</td>
                                    <td class="px-3 py-2 text-right font-bold text-red-600">
                                        {{ number_format($k['selisih'], 0, ',', '.') }} {{ $k['satuan'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <button type="button" onclick="window.scrollTo({top:0,behavior:'smooth'})"
                    class="w-full py-2.5 bg-gray-900 text-white text-xs font-semibold rounded-xl cursor-pointer">Sesuaikan
                    Pesanan</button>
            </div>
        @endif
    </div>

    <script>
        const masterMenus = @json($menuJs);
        const TAMBAHAN_LARGE = @json(\App\Support\UkuranMinuman::TAMBAHAN_HARGA);   // O1
        let keranjang = {};

        // Pulihkan keranjang bila form dikembalikan karena error validasi
        (@json(old('items', []))).forEach(i => {
            const m = masterMenus[i.id_menu];
            if (!m) return;
            const ukuran = i.ukuran === 'Large' ? 'Large' : 'Reguler';
            const key = i.id_menu + '_' + ukuran;
            keranjang[key] = {
                key, id: +i.id_menu, nama: m.nama, ukuran, kategori: m.kategori, qty: +i.qty,
                harga: +m.hargaJual + (ukuran === 'Large' ? TAMBAHAN_LARGE : 0)
            };
        });

        const rp = n => 'Rp' + Math.round(n).toLocaleString('id-ID');

        // O2: true bila halaman dibuka saat happy hour. Server tetap menentukan diskon final saat pesanan disimpan.
        const HAPPY_HOUR = @json($happyHour);

        function tambahItem(id, nama, harga, kategori) {
            // Baca ukuran dari dropdown kartu (menu Makanan tidak punya dropdown -> Reguler)
            const ukuran = document.getElementById('ukuran-' + id)?.value === 'Large' ? 'Large' : 'Reguler';
            const key = id + '_' + ukuran;
            if (keranjang[key]) keranjang[key].qty++;
            else keranjang[key] = {
                key, id, nama, ukuran, kategori, qty: 1,
                harga: +harga + (ukuran === 'Large' ? TAMBAHAN_LARGE : 0)
            };
            render();
        }

        function ubahQty(key, d) {
            if (!keranjang[key]) return;
            keranjang[key].qty += d;
            if (keranjang[key].qty <= 0) delete keranjang[key];
            render();
        }

        function render() {
            const items = Object.values(keranjang);
            document.getElementById('jmlMenu').textContent = items.length + ' Menu';
            document.getElementById('btnSimpan').disabled = !items.length;

            let sub = 0,
                subMinuman = 0;
            document.getElementById('listKeranjang').innerHTML = items.length ? items.map(it => {
                    sub += it.harga * it.qty;
                    if (it.kategori === 'Minuman') subMinuman += it.harga * it.qty;
                    return `<div class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-gray-50 border border-gray-200/80">
            <div class="min-w-0 flex-1"><p class="text-xs font-bold text-gray-900 truncate">${it.nama}${it.ukuran === 'Large' ? ' <span class="text-[10px] font-semibold text-amber-600">(Large)</span>' : ''}</p><p class="text-[11px] text-gray-500">${rp(it.harga)} &times; ${it.qty}</p></div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="text-xs font-bold text-gray-900">${rp(it.harga * it.qty)}</span>
                <div class="inline-flex items-center bg-white border border-gray-200 rounded-lg text-xs">
                    <button type="button" onclick="ubahQty('${it.key}',-1)" class="px-2 py-0.5 font-bold hover:bg-gray-100 cursor-pointer">&minus;</button>
                    <span class="px-1.5 font-semibold">${it.qty}</span>
                    <button type="button" onclick="ubahQty('${it.key}',1)" class="px-2 py-0.5 font-bold hover:bg-gray-100 cursor-pointer">+</button>
                </div>
                <button type="button" onclick="delete keranjang['${it.key}'];render()" class="text-gray-400 hover:text-red-600 text-xs px-1 cursor-pointer">&times;</button>
            </div>
        </div>`;
                }).join('') :
                `<div class="rounded-xl border border-dashed border-gray-200 p-5 text-center text-xs text-gray-400">Belum ada menu dipilih.</div>`;

            document.getElementById('hiddenKeranjang').innerHTML = items.map((it, idx) =>
                `<input type="hidden" name="items[${idx}][id_menu]" value="${it.id}"><input type="hidden" name="items[${idx}][qty]" value="${it.qty}"><input type="hidden" name="items[${idx}][ukuran]" value="${it.ukuran}">`
            ).join('');

            // Service dan pajak dihitung dari subtotal setelah diskon
            const disk = HAPPY_HOUR ? Math.round(subMinuman * 0.20) : 0,
                dasar = sub - disk,
                srv = Math.round(dasar * 0.05),
                pjk = Math.round((dasar + srv) * 0.10);
            document.getElementById('tSub').textContent = rp(sub);
            document.getElementById('barisDiskon').classList.toggle('hidden', disk <= 0);
            document.getElementById('barisDiskon').classList.toggle('flex', disk > 0);
            document.getElementById('tDiskon').textContent = '-' + rp(disk);
            document.getElementById('tSrv').textContent = rp(srv);
            document.getElementById('tPjk').textContent = rp(pjk);
            document.getElementById('tTot').textContent = rp(dasar + srv + pjk);
        }

        document.querySelectorAll('.btn-meja').forEach(b => b.onclick = function() {
            document.getElementById('inputMeja').value = this.dataset.meja;
            document.getElementById('badgeMeja').textContent = 'Meja ' + this.dataset.meja;
            document.querySelectorAll('.btn-meja').forEach(x => x.className =
                'btn-meja py-1.5 rounded-xl border text-xs font-semibold transition cursor-pointer bg-gray-50 text-gray-700 border-gray-200 hover:bg-gray-100'
            );
            this.className =
                'btn-meja py-1.5 rounded-xl border text-xs font-semibold transition cursor-pointer bg-gray-900 text-white border-gray-900';
        });

        document.querySelectorAll('.btn-metode').forEach(b => b.onclick = function() {
            document.getElementById('inputMetode').value = this.dataset.metode;
            document.querySelectorAll('.btn-metode').forEach(x => x.className =
                'btn-metode py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer text-gray-500 hover:text-gray-900'
            );
            this.className =
                'btn-metode py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer bg-white text-gray-900 shadow-2xs';
        });

        let tabAktif = 'semua';
        const filterMenu = () => {
            const q = document.getElementById('cariMenu').value.toLowerCase().trim();
            document.querySelectorAll('.kartu-menu').forEach(k => k.style.display = (k.dataset.nama.includes(q) && (
                tabAktif === 'semua' || k.dataset.status === tabAktif)) ? '' : 'none');
        };
        document.getElementById('cariMenu').oninput = filterMenu;
        document.querySelectorAll('.tab-btn').forEach(b => b.onclick = function() {
            tabAktif = this.dataset.filter;
            document.querySelectorAll('.tab-btn').forEach(x => x.className =
                'tab-btn px-3 py-1.5 rounded-lg text-gray-500 hover:text-gray-900 transition cursor-pointer');
            this.className =
                'tab-btn px-3 py-1.5 rounded-lg bg-white text-gray-900 font-semibold shadow-2xs transition cursor-pointer';
            filterMenu();
        });

        render();
        document.getElementById('statusTransaksi')?.scrollIntoView({
            behavior: 'smooth'
        });
    </script>
@endsection
