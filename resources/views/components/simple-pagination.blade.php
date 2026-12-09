@props(['paginator', 'pageName' => 'page'])

@if ($paginator && method_exists($paginator, 'hasPages') && $paginator->hasPages())
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 px-4 py-3 bg-surface-container-high/80 border-t border-outline-variant/20 rounded-b-xl">
        <div class="text-xs text-on-surface-variant">
            Menampilkan
            <span class="font-bold text-on-surface">{{ $paginator->firstItem() ?? 0 }}</span>–<span class="font-bold text-on-surface">{{ $paginator->lastItem() ?? 0 }}</span>
            dari
            <span class="font-bold text-on-surface">{{ $paginator->total() }}</span> data
            <span class="mx-1.5 opacity-40">•</span>
            Halaman <span class="font-bold text-primary">{{ $paginator->currentPage() }}</span> / {{ $paginator->lastPage() }}
        </div>

        <div class="flex items-center gap-2">
            @if ($paginator->onFirstPage())
                <button type="button" disabled
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-surface-container text-on-surface-variant/40 border border-outline-variant/20 cursor-not-allowed">
                    <span class="material-symbols-outlined text-[16px]">chevron_left</span>
                    <span>Previous</span>
                </button>
            @else
                <button type="button" wire:click="previousPage('{{ $pageName }}')" wire:loading.attr="disabled"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-surface-container hover:bg-primary hover:text-on-primary text-on-surface border border-outline-variant/40 hover:border-primary transition-all cursor-pointer">
                    <span class="material-symbols-outlined text-[16px]">chevron_left</span>
                    <span>Previous</span>
                </button>
            @endif

            @if ($paginator->hasMorePages())
                <button type="button" wire:click="nextPage('{{ $pageName }}')" wire:loading.attr="disabled"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-primary text-on-primary hover:bg-primary-fixed-dim border border-primary transition-all shadow-sm shadow-primary/20 cursor-pointer">
                    <span>Next</span>
                    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                </button>
            @else
                <button type="button" disabled
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-surface-container text-on-surface-variant/40 border border-outline-variant/20 cursor-not-allowed">
                    <span>Next</span>
                    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                </button>
            @endif
        </div>
    </div>
@endif
