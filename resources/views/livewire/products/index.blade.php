<div class="min-h-screen bg-[#fff8ed]">
    <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('dashboard') }}" class="flex shrink-0 items-center gap-3 text-lg font-bold tracking-tight text-slate-900">
                <span class="flex size-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#ffab70] to-[#e87567] text-white shadow-lg shadow-[#d96b57]/20"><flux:icon name="shopping-bag" class="size-5" /></span>
                <span>Pasar<span class="text-[#d96b57]">Kita</span></span>
            </a>

            <div class="flex items-center gap-2 sm:gap-4">
                <span class="hidden items-center gap-2 rounded-full bg-[#ddf7f4] px-3 py-1.5 text-xs font-bold text-[#287477] md:inline-flex">
                    <span class="size-1.5 rounded-full bg-[#52c9cf]"></span>
                    Toko aktif
                </span>
                <div x-data="{ open: false }" class="relative">
                    <button
                        type="button"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        class="inline-flex items-center gap-2 rounded-xl border border-[#f1dfca] bg-white px-3 py-2.5 text-sm font-medium text-slate-600 shadow-sm transition hover:border-[#8ddfe0] hover:bg-[#effbfa] hover:text-[#287477]"
                    >
                        <flux:icon name="information-circle" class="size-4" />
                        <span class="hidden sm:inline">Info Sistem</span>
                        <flux:icon name="chevron-down" variant="mini" class="size-3" />
                    </button>
                    <div x-show="open" @click.outside="open = false" x-transition x-cloak class="absolute right-0 z-30 mt-2 w-72 rounded-xl border border-slate-200 bg-white p-4 shadow-xl">
                        <p class="font-semibold text-slate-900">Status aplikasi</p>
                        <div class="mt-3 space-y-3 text-sm text-slate-600">
                            <p class="flex items-center justify-between"><span>Aplikasi</span><flux:badge color="green">Aktif</flux:badge></p>
                            <p class="flex items-center justify-between"><span>Autentikasi</span><span class="font-medium text-slate-800">Livewire 4</span></p>
                            <p class="flex items-center justify-between"><span>Data inventaris</span><span class="font-medium text-slate-800">Tersimpan</span></p>
                        </div>
                        <p class="mt-3 border-t border-slate-100 pt-3 text-xs leading-5 text-slate-400">Perubahan data tersimpan otomatis ke database.</p>
                    </div>
                </div>

                <div class="hidden items-center gap-2.5 sm:flex">
                    <span class="flex size-9 items-center justify-center rounded-full bg-gradient-to-br from-[#ffe3c3] to-[#ffc5b4] text-sm font-bold text-[#9b5542] ring-2 ring-white">
                        {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div class="text-right">
                        <p class="max-w-36 truncate text-sm font-semibold text-slate-800">{{ auth()->user()->name }}</p>
                        <p class="max-w-36 truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <flux:button type="button" variant="ghost" icon="arrow-right-start-on-rectangle" wire:click="logout" aria-label="Keluar" class="!rounded-xl !text-slate-600 hover:!bg-[#fff0eb] hover:!text-[#cf5e58]">
                    <span class="hidden sm:inline">Keluar</span>
                </flux:button>
            </div>
        </div>
    </header>

    <main class="relative mx-auto max-w-7xl overflow-hidden px-4 py-7 sm:px-6 sm:py-9 lg:px-8">
        <div class="pointer-events-none absolute -right-36 top-12 size-96 rounded-full bg-[#ffd9b3]/60 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-40 top-[28rem] size-80 rounded-full bg-cyan-100/70 blur-3xl"></div>

        <section class="relative isolate mb-7 overflow-hidden rounded-[1.75rem] bg-gradient-to-br from-[#ffb47c] via-[#ffc66f] to-[#ffe09a] px-6 py-7 text-[#50372f] shadow-2xl shadow-[#9c6544]/15 sm:px-9 sm:py-9">
            <div class="pointer-events-none absolute -right-16 -top-32 size-80 rounded-full border border-white/45"></div>
            <div class="pointer-events-none absolute -right-4 -top-20 size-56 rounded-full border border-white/45"></div>
            <div class="pointer-events-none absolute bottom-0 right-1/4 size-48 rounded-full bg-cyan-300/70 blur-3xl"></div>
            <div class="pointer-events-none absolute left-1/3 top-0 h-px w-1/3 bg-gradient-to-r from-transparent via-white/80 to-transparent"></div>
            <div class="relative grid items-center gap-8 lg:grid-cols-[1.25fr_0.75fr]">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/60 bg-white/55 px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#80513e] shadow-sm">
                        <flux:icon name="sparkles" variant="mini" class="size-3.5 text-[#df705a]" /> Your shop, your rules
                    </span>
                    <h1 class="mt-5 max-w-2xl text-4xl font-black tracking-[-0.045em] sm:text-5xl">
                        Hai, {{ explode(' ', trim(auth()->user()->name))[0] }}<span class="text-[#df705a]">!</span>
                    </h1>
                    <p class="mt-3 max-w-xl text-base leading-7 text-[#694b3b]/85 sm:text-lg">
                        Cek stok, atur produk, lanjut gas jualan. <span class="font-bold text-[#50372f]">Biar urusan toko makin effortless.</span>
                    </p>
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        @unless($showTrash)
                            <flux:button variant="primary" icon="plus" wire:click="startCreate" class="!border-0 !bg-[#e87567] !font-bold !text-white !shadow-lg !shadow-[#d96b57]/20 hover:!bg-[#d96062]">
                                Drop produk baru
                            </flux:button>
                        @endunless
                        <button
                            type="button"
                            wire:click="$set('showTrash', {{ $showTrash ? 'false' : 'true' }})"
                            class="inline-flex h-10 items-center gap-2 rounded-xl border border-white/65 bg-white/40 px-4 text-sm font-bold text-[#67483a] transition hover:bg-white/65"
                        >
                            <flux:icon name="{{ $showTrash ? 'archive-box' : 'trash' }}" variant="mini" class="size-4" />
                            {{ $showTrash ? 'Kembali ke produk' : 'Lihat tempat sampah' }}
                        </button>
                    </div>
                </div>

                <div class="relative hidden min-h-56 items-center justify-center lg:flex">
                    <div class="absolute size-52 rounded-full bg-cyan-300/75 blur-2xl"></div>
                    <div class="absolute right-8 top-2 size-3 rotate-12 rounded-sm bg-[#ff8475]"></div>
                    <div class="absolute bottom-1 left-8 size-4 rounded-full bg-white"></div>
                    <div class="relative w-full max-w-xs rotate-[-3deg] rounded-[1.5rem] border border-white/70 bg-white/60 p-5 shadow-2xl shadow-[#9c6544]/15 backdrop-blur-md">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold text-[#805e4d]/75">Inventory mood</p>
                                <p class="mt-1 text-lg font-bold text-[#50372f]">{{ $statistics['low_stock'] > 0 ? 'Perlu perhatian' : 'Stok dalam kondisi baik' }}</p>
                            </div>
                            <span class="flex size-11 items-center justify-center rounded-2xl {{ $statistics['low_stock'] > 0 ? 'bg-[#ffb45c] text-[#65402d]' : 'bg-[#8cdee0] text-[#28666c]' }}">
                                <flux:icon name="{{ $statistics['low_stock'] > 0 ? 'exclamation-triangle' : 'check-badge' }}" class="size-5" />
                            </span>
                        </div>
                        <div class="mt-5 flex items-center gap-2">
                            <span class="flex size-9 items-center justify-center rounded-xl bg-[#ffe6cb] text-[#ad6548]"><flux:icon name="cube" variant="mini" /></span>
                            <span class="flex size-9 items-center justify-center rounded-xl bg-[#ddf7f4] text-[#287477]"><flux:icon name="archive-box" variant="mini" /></span>
                            <span class="flex size-9 items-center justify-center rounded-xl bg-[#ffe5e1] text-[#c25c58]"><flux:icon name="tag" variant="mini" /></span>
                            <span class="ml-auto text-xs font-semibold text-[#805e4d]/75">{{ count($categories) }} kategori</span>
                        </div>
                        <div class="mt-4 flex items-center justify-between rounded-xl border border-[#f0dfcf] bg-white/70 px-3 py-2.5">
                            <span class="text-xs font-medium text-[#805e4d]/75">Stok yang butuh restock</span>
                            <span class="text-sm font-bold {{ $statistics['low_stock'] > 0 ? 'text-[#c05d45]' : 'text-[#287477]' }}">{{ number_format($statistics['low_stock'], 0, ',', '.') }}</span>
                        </div>
                        <p class="mt-2 text-[11px] font-medium text-[#805e4d]/70">Stay ready, keep it stocked.</p>
                    </div>
                    <span class="absolute -left-1 top-4 flex size-12 rotate-12 items-center justify-center rounded-2xl border border-white/80 bg-[#ff8d83] text-white shadow-xl shadow-[#d96b57]/20">
                        <flux:icon name="sparkles" class="size-5" />
                    </span>
                    <span class="absolute -bottom-1 right-2 rotate-3 rounded-full bg-[#8cdee0] px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-[#285e62] shadow-lg">main character energy</span>
                </div>
            </div>
        </section>

        <section class="relative grid grid-cols-1 gap-4 sm:grid-cols-3">
            <flux:card class="group relative overflow-hidden !rounded-2xl !border-[#f2d9c0] !bg-gradient-to-br !from-white !to-[#fff0df] !p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:!border-[#efb991] hover:shadow-xl hover:shadow-[#9c6544]/10">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#ffb47c] to-[#e87567]"></div>
                <div class="pointer-events-none absolute -right-8 -top-8 size-28 rounded-full bg-[#ffe4cb]/80 transition duration-300 group-hover:scale-125"></div>
                <div class="flex items-start justify-between">
                    <div class="relative">
                        <p class="text-sm font-semibold text-[#80513e]">Produk aktif <span class="ml-1 text-[#e87567]">✦</span></p>
                        <p class="mt-3 text-4xl font-black tracking-tight text-[#50372f]">{{ number_format($statistics['total_products'], 0, ',', '.') }}</p>
                        <p class="mt-2 text-xs font-medium text-[#966d59]">Jenis barang terdaftar</p>
                    </div>
                    <span class="relative flex size-12 items-center justify-center rounded-2xl bg-[#e87567] text-white shadow-lg shadow-[#e87567]/25 transition group-hover:rotate-6 group-hover:scale-105"><flux:icon name="cube" class="size-5" /></span>
                </div>
            </flux:card>
            <flux:card class="group relative overflow-hidden !rounded-2xl !border-[#ccebea] !bg-gradient-to-br !from-white !to-[#e9f9f7] !p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:!border-[#98dcda] hover:shadow-xl hover:shadow-[#357c7c]/10">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#70d6d5] to-[#55bfc9]"></div>
                <div class="pointer-events-none absolute -right-8 -top-8 size-28 rounded-full bg-[#d7f3f1]/80 transition duration-300 group-hover:scale-125"></div>
                <div class="flex items-start justify-between">
                    <div class="relative">
                        <p class="text-sm font-semibold text-[#326e70]">Total stok <span class="ml-1 text-[#42aeb6]">↗</span></p>
                        <p class="mt-3 text-4xl font-black tracking-tight text-[#294f50]">{{ number_format($statistics['total_stock'], 0, ',', '.') }}</p>
                        <p class="mt-2 text-xs font-medium text-[#568789]">Unit di seluruh produk</p>
                    </div>
                    <span class="relative flex size-12 items-center justify-center rounded-2xl bg-[#55bec7] text-white shadow-lg shadow-[#55bec7]/25 transition group-hover:-rotate-6 group-hover:scale-105"><flux:icon name="archive-box" class="size-5" /></span>
                </div>
            </flux:card>
            <flux:card class="group relative overflow-hidden !rounded-2xl !border-[#f7dda1] !bg-gradient-to-br !from-white !to-[#fff8df] !p-5 shadow-sm transition duration-200 hover:-translate-y-1 hover:!border-[#f0ca75] hover:shadow-xl hover:shadow-[#9c6544]/10">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-[#f6c95f] to-[#ff8c76]"></div>
                <div class="pointer-events-none absolute -right-8 -top-8 size-28 rounded-full bg-[#fff0bf]/80 transition duration-300 group-hover:scale-125"></div>
                <div class="flex items-start justify-between">
                    <div class="relative">
                        <p class="text-sm font-semibold text-[#8d6137]">Perlu restock <span class="ml-1 text-[#e87567]">!</span></p>
                        <p class="mt-3 text-4xl font-black tracking-tight text-[#684a32]">{{ number_format($statistics['low_stock'], 0, ',', '.') }}</p>
                        <p class="mt-2 text-xs font-medium text-[#9b7954]">Stok di bawah 5 unit</p>
                    </div>
                    <span class="relative flex size-12 items-center justify-center rounded-2xl bg-[#f2bd54] text-[#65402d] shadow-lg shadow-[#f2bd54]/25 transition group-hover:rotate-6 group-hover:scale-105"><flux:icon name="exclamation-triangle" class="size-5" /></span>
                </div>
            </flux:card>
        </section>

        <flux:card class="relative mt-6 !overflow-hidden !rounded-2xl !border-[#f0dfcf] !bg-white !p-0 shadow-sm">
            <div class="flex flex-col gap-4 border-b border-[#f4e3d2] bg-gradient-to-r from-white via-white to-[#fff3e5] p-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div class="flex items-start gap-3">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#ffe4cc] text-[#a75c42]"><flux:icon name="{{ $showTrash ? 'trash' : 'squares-2x2' }}" class="size-5" /></span>
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">{{ $showTrash ? 'Tempat sampah' : 'Daftar produk' }}</h2>
                        <p class="mt-1 text-sm text-slate-500">{{ $showTrash ? 'Pulihkan produk atau hapus secara permanen.' : 'Cari dan atur produk yang tersedia di tokomu.' }}</p>
                    </div>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <div class="min-w-0 sm:w-64">
                        <flux:input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari nama, SKU, kategori..." icon="magnifying-glass" />
                    </div>
                    @unless($showTrash)
                        <select wire:model.live="categoryFilter" class="h-10 rounded-lg border border-[#efdcc8] bg-white px-3 text-sm text-slate-700 outline-none transition focus:border-[#55bec7] focus:ring-2 focus:ring-[#55bec7]/20">
                            <option value="all">Semua kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}">{{ $category }}</option>
                            @endforeach
                        </select>
                    @endunless
                </div>
            </div>

            <div class="mx-5 mt-4 inline-flex items-center gap-1 rounded-xl bg-[#fff3e5] p-1 sm:mx-6">
                <button type="button" wire:click="$set('showTrash', false)" class="inline-flex items-center gap-2 rounded-lg px-3.5 py-2 text-sm font-semibold transition {{ !$showTrash ? 'bg-white text-[#c45e53] shadow-sm ring-1 ring-[#f1d9c7]' : 'text-slate-500 hover:text-[#c45e53]' }}">
                    <flux:icon name="cube" variant="mini" class="size-4" />
                    Produk aktif
                </button>
                <button type="button" wire:click="$set('showTrash', true)" class="inline-flex items-center gap-2 rounded-lg px-3.5 py-2 text-sm font-semibold transition {{ $showTrash ? 'bg-white text-[#c45e53] shadow-sm ring-1 ring-[#f1d9c7]' : 'text-slate-500 hover:text-[#c45e53]' }}">
                    <flux:icon name="trash" variant="mini" class="size-4" />
                    Tempat sampah
                </button>
            </div>

            <div class="space-y-3 px-5 pb-5 pt-4 sm:hidden">
                @forelse($products as $product)
                    <article wire:key="mobile-product-{{ $product->id }}" class="rounded-2xl border border-[#f0dfcf] bg-white p-4 shadow-sm">
                        <div class="flex items-start gap-3">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#ffe5cf] to-[#ffe8e5] text-[#c3644f] ring-1 ring-[#f3d9c5]"><flux:icon name="cube" class="size-5" /></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold text-slate-800">{{ $product->name }}</p>
                                <p class="mt-0.5 text-xs text-slate-400">SKU: {{ $product->sku }}</p>
                                <flux:badge color="zinc" class="mt-2 !border-[#ccebea] !bg-[#e9f9f7] !text-[#32777a]">{{ $product->category }}</flux:badge>
                            </div>
                            <div class="flex shrink-0 gap-1">
                                @if($showTrash)
                                    <flux:button size="sm" variant="ghost" icon="arrow-path" wire:click="restoreProduct({{ $product->id }})" aria-label="Pulihkan {{ $product->name }}" />
                                    <flux:button size="sm" variant="ghost" icon="trash" wire:click="forceDeleteProduct({{ $product->id }})" wire:confirm="Hapus produk ini secara permanen? Tindakan ini tidak dapat dibatalkan." aria-label="Hapus permanen {{ $product->name }}" class="!text-[#cf5e58]" />
                                @else
                                    <flux:button size="sm" variant="ghost" icon="pencil-square" wire:click="editProduct({{ $product->id }})" aria-label="Edit {{ $product->name }}" />
                                    <flux:button size="sm" variant="ghost" icon="archive-box" wire:click="moveToTrash({{ $product->id }})" wire:confirm="Pindahkan produk ini ke tempat sampah?" aria-label="Hapus {{ $product->name }}" class="!text-[#9b7966] hover:!text-[#cf5e58]" />
                                @endif
                            </div>
                        </div>
                        <div class="mt-4 flex items-end justify-between gap-3 border-t border-[#f5ece5] pt-3">
                            <div>
                                <p class="text-[11px] font-medium uppercase tracking-wide text-[#9c8578]">Harga</p>
                                <p class="mt-1 font-bold text-[#50372f]">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[11px] font-medium uppercase tracking-wide text-[#9c8578]">Stok</p>
                                <div class="mt-1 flex items-center justify-end gap-1.5">
                                    <span class="text-sm font-bold {{ $product->stock === 0 ? 'text-[#c2505b]' : ($product->stock < 5 ? 'text-[#b46b35]' : 'text-slate-700') }}">{{ number_format($product->stock, 0, ',', '.') }} unit</span>
                                    @if($product->stock === 0)
                                        <span class="rounded-full bg-[#ffe5e5] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#bd5360]">Habis</span>
                                    @elseif($product->stock < 5)
                                        <span class="rounded-full bg-[#fff0cf] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#a66a2c]">Menipis</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-[#e9d8c8] bg-[#fffcf8] px-5 py-10 text-center">
                        <span class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-[#fff0dc] text-[#c77c59]"><flux:icon name="magnifying-glass" class="size-6" /></span>
                        <p class="mt-3 font-semibold text-slate-700">{{ $search !== '' ? 'Produk tidak ditemukan' : 'Belum ada produk di sini' }}</p>
                        <p class="mt-1 text-sm text-slate-400">{{ $search !== '' ? 'Coba kata kunci lain.' : 'Produk yang kamu tambahkan akan muncul di sini.' }}</p>
                    </div>
                @endforelse
            </div>

            <div class="hidden overflow-x-auto px-5 pb-5 pt-3 sm:block sm:px-6">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-[#f3e7dd] text-xs font-semibold uppercase tracking-wide text-[#9c8578]">
                            <th class="py-3 pr-4">Produk</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Harga</th>
                            <th class="px-4 py-3">Stok</th>
                            <th class="py-3 pl-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f5ece5]">
                        @forelse($products as $product)
                            <tr wire:key="product-{{ $product->id }}" class="group transition-colors hover:bg-[#fff9f2]">
                                <td class="py-4 pr-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-[#ffe5cf] to-[#ffe8e5] text-[#c3644f] ring-1 ring-[#f3d9c5]"><flux:icon name="cube" class="size-5" /></span>
                                        <div>
                                            <p class="font-semibold text-slate-800">{{ $product->name }}</p>
                                            <p class="mt-0.5 text-xs text-slate-400">SKU: {{ $product->sku }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4"><flux:badge color="zinc" class="!border-[#ccebea] !bg-[#e9f9f7] !text-[#32777a]">{{ $product->category }}</flux:badge></td>
                                <td class="px-4 py-4 font-semibold text-slate-800">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold {{ $product->stock === 0 ? 'text-[#c2505b]' : ($product->stock < 5 ? 'text-[#b46b35]' : 'text-slate-700') }}">{{ number_format($product->stock, 0, ',', '.') }} unit</span>
                                        @if($product->stock === 0)
                                            <span class="rounded-full bg-[#ffe5e5] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#bd5360]">Habis</span>
                                        @elseif($product->stock < 5)
                                            <span class="rounded-full bg-[#fff0cf] px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-[#a66a2c]">Menipis</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-4 pl-4">
                                    <div class="flex justify-end gap-1">
                                        @if($showTrash)
                                            <flux:button size="sm" variant="ghost" icon="arrow-path" wire:click="restoreProduct({{ $product->id }})" aria-label="Pulihkan {{ $product->name }}" />
                                            <flux:button size="sm" variant="ghost" icon="trash" wire:click="forceDeleteProduct({{ $product->id }})" wire:confirm="Hapus produk ini secara permanen? Tindakan ini tidak dapat dibatalkan." aria-label="Hapus permanen {{ $product->name }}" class="!text-[#cf5e58]" />
                                        @else
                                            <flux:button size="sm" variant="ghost" icon="pencil-square" wire:click="editProduct({{ $product->id }})" aria-label="Edit {{ $product->name }}" />
                                            <flux:button size="sm" variant="ghost" icon="archive-box" wire:click="moveToTrash({{ $product->id }})" wire:confirm="Pindahkan produk ini ke tempat sampah?" aria-label="Hapus {{ $product->name }}" class="!text-[#9b7966] hover:!text-[#cf5e58]" />
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-16 text-center">
                                    <span class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-[#fff0dc] text-[#c77c59]"><flux:icon name="magnifying-glass" class="size-6" /></span>
                                    <p class="mt-3 font-semibold text-slate-700">{{ $search !== '' ? 'Produk tidak ditemukan' : 'Belum ada produk di sini' }}</p>
                                    <p class="mt-1 text-sm text-slate-400">{{ $search !== '' ? 'Coba kata kunci lain.' : 'Produk yang kamu tambahkan akan muncul di sini.' }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </flux:card>
        <p class="mt-5 text-center text-xs text-slate-400">PasarKita · Kelola inventaris dengan lebih tenang</p>
    </main>

    @if($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#50372f]/45 p-4 backdrop-blur-sm" wire:click.self="$set('showForm', false)">
            <flux:card class="w-full max-w-xl !rounded-2xl !bg-white !p-0 shadow-2xl">
                <form wire:submit="saveProduct">
                    <div class="border-b border-slate-100 px-6 py-5">
                        <h2 class="text-lg font-semibold text-slate-900">{{ $editingProductId ? 'Edit produk' : 'Tambah produk baru' }}</h2>
                        <p class="mt-1 text-sm text-slate-500">Lengkapi informasi produk dan stok barang.</p>
                    </div>
                    <div class="grid grid-cols-1 gap-4 px-6 py-5 sm:grid-cols-2">
                        <flux:input label="Nama produk" wire:model="name" placeholder="Contoh: Tas kanvas" required />
                        <flux:input label="SKU" wire:model="sku" placeholder="Contoh: TAS-001" required />
                        <flux:input label="Kategori" wire:model="productCategory" placeholder="Contoh: Aksesori" required />
                        <flux:input label="Harga (Rp)" type="number" min="0" step="1000" wire:model="price" placeholder="125000" required />
                        <flux:input label="Jumlah stok" type="number" min="0" step="1" wire:model="stock" placeholder="20" required />
                        <div class="sm:col-span-2">
                            <flux:textarea label="Deskripsi (opsional)" wire:model="description" rows="3" placeholder="Informasi singkat tentang produk" />
                        </div>
                    </div>
                    <div class="flex justify-end gap-3 border-t border-slate-100 px-6 py-4">
                        <flux:button type="button" variant="ghost" wire:click="$set('showForm', false)">Batal</flux:button>
                        <flux:button type="submit" variant="primary" class="!bg-[#e87567] hover:!bg-[#d96062]">
                            {{ $editingProductId ? 'Simpan perubahan' : 'Simpan produk' }}
                        </flux:button>
                    </div>
                </form>
            </flux:card>
        </div>
    @endif
</div>
