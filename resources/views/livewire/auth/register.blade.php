<main class="relative flex min-h-screen items-center justify-center overflow-hidden bg-[#fff8ed] px-4 py-8 sm:py-12">
    <div class="pointer-events-none absolute -left-24 top-1/4 size-72 rounded-full bg-orange-200/60 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-20 bottom-0 size-80 rounded-full bg-cyan-200/60 blur-3xl"></div>
    <div class="relative grid w-full max-w-5xl overflow-hidden rounded-[1.75rem] border border-[#f4dfc7] bg-white shadow-2xl shadow-[#8d5b3e]/10 lg:grid-cols-2">
        <section class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-[#ffb37b] via-[#ffc66f] to-[#ffe19b] p-10 text-[#50372f] sm:p-12 lg:flex">
            <div class="pointer-events-none absolute -right-24 -top-20 size-72 rounded-full border border-white/45"></div>
            <div class="pointer-events-none absolute bottom-10 left-1/3 size-48 rounded-full bg-cyan-300/70 blur-3xl"></div>
            <div class="pointer-events-none absolute bottom-8 left-10 size-20 rounded-full bg-[#ff8475]/60 blur-2xl"></div>
            <a href="{{ route('login') }}" class="relative flex items-center gap-3 text-lg font-bold tracking-tight">
                <span class="flex size-11 items-center justify-center rounded-2xl bg-white/80 text-[#dd7059] shadow-lg shadow-[#a75c3c]/15"><flux:icon name="shopping-bag" class="size-6" /></span>
                <span>Pasar<span class="text-[#d96b57]">Kita</span></span>
            </a>
            <div class="relative max-w-sm">
                <span class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/60 bg-white/50 px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-[0.16em] text-[#80513e]">
                    <flux:icon name="sparkles" variant="mini" class="size-3.5 text-[#e2765b]" />
                    New era, new store
                </span>
                <h1 class="text-4xl font-black leading-[1.08] tracking-[-0.045em]">Mimpi jualan?<br><span class="text-[#d85f5b]">Gas bikin nyata.</span></h1>
                <p class="mt-5 max-w-xs text-sm leading-6 text-[#65483b]/85">Bikin akun, rapikan produk, dan mulai perjalanan tokomu. Pelan-pelan asal konsisten ✦</p>
                <div class="mt-7 inline-flex rotate-[-3deg] items-center gap-2 rounded-2xl bg-[#ff8d83] px-4 py-3 text-sm font-extrabold text-white shadow-lg shadow-[#d96b57]/20">
                    <flux:icon name="heart" variant="mini" class="size-4" />
                    Small biz, big dreams
                </div>
            </div>
            <p class="relative text-xs font-medium text-[#765b4a]/80">Your next chapter starts here.</p>
        </section>

        <section class="px-6 py-8 sm:px-12 sm:py-12">
            <a href="{{ route('login') }}" class="mb-8 flex items-center gap-3 text-lg font-bold tracking-tight text-slate-900 lg:hidden">
                <span class="flex size-10 items-center justify-center rounded-xl bg-gradient-to-br from-[#ff9d70] to-[#e87567] text-white shadow-lg shadow-[#d96b57]/20"><flux:icon name="shopping-bag" class="size-5" /></span>
                <span>Pasar<span class="text-[#d96b57]">Kita</span></span>
            </a>
            <div class="mx-auto max-w-md">
                <p class="inline-flex items-center gap-2 rounded-full bg-[#fff0dc] px-3 py-1.5 text-xs font-bold uppercase tracking-wider text-[#9a6046]">
                    <span class="size-1.5 rounded-full bg-[#ff8b76]"></span>
                    Join the club
                </p>
                <h2 class="mt-4 text-3xl font-black tracking-tight text-[#3d302a] sm:text-4xl">Bikin akun, <span class="text-[#df705a]">bestie.</span></h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">Satu langkah kecil buat toko yang makin tertata.</p>

                <form wire:submit="register" class="mt-7 space-y-4">
                    <flux:input label="Nama lengkap" wire:model="name" placeholder="Nama kamu" autocomplete="name" required />
                    <flux:input label="Email" type="email" wire:model="email" placeholder="nama@email.com" autocomplete="email" required />
                    <flux:input label="Kata sandi" type="password" wire:model="password" placeholder="Minimal 8 karakter" autocomplete="new-password" viewable required />
                    <flux:input label="Ulangi kata sandi" type="password" wire:model="password_confirmation" placeholder="Ketik ulang kata sandi" autocomplete="new-password" required />
                    <flux:button variant="primary" type="submit" class="mt-2 w-full !bg-[#e87567] !font-bold !text-white shadow-lg shadow-[#e87567]/20 hover:!bg-[#d96062]">
                        Gas, buat akun <span class="ml-1">↗</span>
                    </flux:button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-[#d96b57] hover:text-[#b94f58]">Masuk aja ✦</a>
                </p>
            </div>
        </section>
    </div>
</main>
