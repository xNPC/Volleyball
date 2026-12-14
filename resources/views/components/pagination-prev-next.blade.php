@props(['paginator', 'pageName'])

@if ($paginator->hasPages())
    <div {{ $attributes->merge(['class' => 'flex flex-wrap items-center justify-center gap-3 border-t border-slate-100 px-4 py-3 text-sm']) }}>
        <button type="button"
                wire:click="previousPage('{{ $pageName }}')"
                @disabled($paginator->onFirstPage())
                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-semibold text-brand-700 shadow-sm transition hover:border-accent-200 hover:bg-accent-50 hover:text-accent-700 disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:border-slate-200 disabled:hover:bg-white disabled:hover:text-brand-700">
            @svg('lucide-arrow-left', 'h-4 w-4')Назад
        </button>

        <span class="text-slate-500">
            Страница <span class="font-semibold text-brand-700">{{ $paginator->currentPage() }}</span>
            из <span class="font-semibold text-brand-700">{{ $paginator->lastPage() }}</span>
            <span class="mx-1 text-slate-300">·</span>
            показаны {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} из {{ $paginator->total() }}
        </span>

        <button type="button"
                wire:click="nextPage('{{ $pageName }}')"
                @disabled(! $paginator->hasMorePages())
                class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-semibold text-brand-700 shadow-sm transition hover:border-accent-200 hover:bg-accent-50 hover:text-accent-700 disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:border-slate-200 disabled:hover:bg-white disabled:hover:text-brand-700">
            Вперёд@svg('lucide-arrow-right', 'h-4 w-4')
        </button>
    </div>
@endif
