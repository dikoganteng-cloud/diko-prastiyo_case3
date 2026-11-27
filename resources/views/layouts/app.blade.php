<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f766e">
    <title>{{ $title ?? config('app.name', 'PasarKita') }}</title>
    <link rel="manifest" href="./manifest.json">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @fluxAppearance
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    {{ $slot }}

    <div
        x-data="{ visible: false, message: '', timer: null }"
        x-init="visible = false"
        @notify.window="message = $event.detail.message; visible = true; clearTimeout(timer); timer = setTimeout(() => visible = false, 3500)"
        x-show="visible"
        x-transition.opacity.duration.200ms
        x-cloak
        role="status"
        aria-live="polite"
        class="fixed bottom-5 right-5 z-[100] flex max-w-sm items-center gap-3 rounded-xl bg-slate-900 px-5 py-4 text-sm font-medium text-white shadow-xl"
    >
        <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-emerald-400/20 text-emerald-300">
            <flux:icon name="check" variant="mini" />
        </span>
        <span x-text="message"></span>
        <button type="button" @click="visible = false" class="ml-2 text-slate-400 hover:text-white" aria-label="Tutup notifikasi">
            <flux:icon name="x-mark" variant="mini" />
        </button>
    </div>

    @livewireScripts
    @fluxScripts
</body>
</html>
