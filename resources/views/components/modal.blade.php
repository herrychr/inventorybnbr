@props([
    'name',
    'title',
    'subtitle' => null,
    'maxWidth' => 'max-w-lg',
    'autoOpen' => false,
])

<div
    x-data="{ open: {{ $autoOpen ? 'true' : 'false' }} }"
    x-cloak
    x-show="open"
    x-on:open-modal.window="if ($event.detail === '{{ $name }}') open = true"
    x-on:close-modal.window="if ($event.detail === '{{ $name }}') open = false"
    x-effect="document.body.classList.toggle('overflow-hidden', open)"
    x-on:keydown.escape.window="open = false"
    class="fixed inset-0 z-[60] overflow-y-auto"
    role="dialog"
    aria-modal="true"
    aria-label="{{ $title }}"
>
    <div
        x-show="open"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-navy-950/60 backdrop-blur-sm"
        @click="open = false"
    ></div>

    <div class="relative flex min-h-full items-end justify-center p-0 sm:items-center sm:p-6">
        <div
            x-show="open"
            x-transition:enter="ease-out duration-200"
            x-transition:enter-start="translate-y-6 opacity-0 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100"
            x-transition:leave="ease-in duration-150"
            x-transition:leave-start="translate-y-0 opacity-100 sm:scale-100"
            x-transition:leave-end="translate-y-6 opacity-0 sm:translate-y-0 sm:scale-95"
            class="relative w-full {{ $maxWidth }} rounded-t-3xl bg-white shadow-pop sm:rounded-2xl"
            @click.stop
        >
            <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">{{ $title }}</h3>
                    @if ($subtitle)
                        <p class="mt-0.5 text-xs text-slate-500">{{ $subtitle }}</p>
                    @endif
                </div>
                <button type="button" class="icon-btn h-9 w-9 shrink-0" @click="open = false" aria-label="Tutup dialog">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>

            <div class="px-5 py-5">
                {{ $slot }}
            </div>

            @isset($footer)
                <div class="flex flex-col-reverse gap-2 border-t border-slate-100 px-5 py-4 sm:flex-row sm:justify-end">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>
