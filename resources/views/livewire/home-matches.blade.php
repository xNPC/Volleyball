@php
    $matchGenders = collect($upcomingMatches->items())
        ->merge(collect($pastMatches->items()))
        ->pluck('gender')
        ->filter()
        ->unique();
@endphp

<x-card class="overflow-hidden" x-data="{ active: 'upcoming' }">
    <div class="flex flex-wrap gap-1 border-b border-slate-100 bg-slate-50/70 p-2">
        <button type="button"
                @click="active = 'upcoming'"
                :class="active === 'upcoming' ? 'bg-brand-700 text-white shadow-sm' : 'text-brand-700 hover:bg-slate-200 hover:text-brand-800'"
                class="inline-flex items-center gap-1.5 rounded-lg px-4 py-2 text-sm font-semibold transition">
            @svg('lucide-clock', 'h-4 w-4')Ближайшие матчи ({{ $upcomingMatches->total() }})
        </button>
        <button type="button"
                @click="active = 'past'"
                :class="active === 'past' ? 'bg-brand-700 text-white shadow-sm' : 'text-brand-700 hover:bg-slate-200 hover:text-brand-800'"
                class="inline-flex items-center gap-1.5 rounded-lg px-4 py-2 text-sm font-semibold transition">
            @svg('lucide-activity', 'h-4 w-4')Прошедшие матчи ({{ $pastMatches->total() }})
        </button>
    </div>

    @if ($matchGenders->isNotEmpty())
        <div class="flex flex-wrap items-center gap-4 border-b border-slate-100 bg-white px-6 py-2 text-xs text-slate-500">
            <span class="font-semibold uppercase tracking-wide text-slate-400">Турнир:</span>
            @if ($matchGenders->contains('female'))
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span>Женский
                </span>
            @endif
            @if ($matchGenders->contains('male'))
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-2.5 w-2.5 rounded-full bg-sky-400"></span>Мужской
                </span>
            @endif
        </div>
    @endif

    <div x-show="active === 'upcoming'" x-cloak>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                <tr class="border-b border-slate-100 bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <th class="px-6 py-2 font-semibold">Когда</th>
                    <th class="px-3 py-2 font-semibold">Матч</th>
                    <th class="px-3 py-2 text-right font-semibold">Площадка</th>
                    <th class="px-6 py-2 text-right font-semibold">Турнир</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse ($upcomingMatches as $match)
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="whitespace-nowrap border-l-4 pl-5 pr-6 py-2 text-xs text-slate-500 @if (($match['gender'] ?? null) === 'female') border-rose-400 @elseif (($match['gender'] ?? null) === 'male') border-sky-400 @else border-transparent @endif">
                            <span class="inline-flex items-center gap-1">
                                @svg('lucide-clock', 'inline h-3.5 w-3.5'){{ $match['time'] }}
                            </span>
                            <span class="mx-1.5 text-slate-300">·</span>
                            <span class="inline-flex items-center gap-1">
                                @svg('lucide-calendar-days', 'inline h-3.5 w-3.5'){{ $match['date'] }}
                            </span>
                            @if (!empty($match['broadcast']))
                                <span class="mt-1 inline-flex items-center gap-1 rounded-full bg-red-100 px-2 py-0.5 text-[10px] font-semibold text-red-700">
                                    <span class="relative flex h-1.5 w-1.5">
                                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-500 opacity-75"></span>
                                        <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                    </span>
                                    В эфире
                                </span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-3 py-2">
                            <span class="font-semibold @if (($match['winner'] ?? null) === 'team1') text-emerald-600 @else text-brand-900 @endif">{{ $match['team1_name'] }}</span>
                            <span class="px-1.5 text-slate-300">—</span>
                            <span class="font-semibold @if (($match['winner'] ?? null) === 'team2') text-emerald-600 @else text-brand-900 @endif">{{ $match['team2_name'] }}</span>
                        </td>
                        <td class="whitespace-nowrap px-3 py-2 text-right text-xs text-slate-500">
                            <span class="inline-flex items-center gap-1">@svg('lucide-map-pin', 'inline h-3.5 w-3.5'){{ $match['location'] ?? 'Не указано' }}</span>
                        </td>
                        <td class="whitespace-nowrap px-6 py-2 text-right font-medium text-brand-700">
                            <x-tournament-gender-badge :gender="$match['gender'] ?? null" />
                            <span class="inline-block max-w-[320px] align-middle truncate" title="{{ $match['tournament'] }}">{{ $match['tournament'] }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">Нет предстоящих матчей</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination-prev-next :paginator="$upcomingMatches" page-name="upcoming_page" />
    </div>

    <div x-show="active === 'past'" x-cloak>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                <tr class="border-b border-slate-100 bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <th class="px-6 py-2 font-semibold">Когда</th>
                    <th class="px-3 py-2 font-semibold">Матч</th>
                    <th class="px-3 py-2 text-center font-semibold">Счёт</th>
                    <th class="px-3 py-2 font-semibold">Партии</th>
                    <th class="px-6 py-2 text-right font-semibold">Турнир</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse ($pastMatches as $match)
                    <tr class="transition hover:bg-slate-50/70">
                        <td class="whitespace-nowrap border-l-4 pl-5 pr-6 py-2 text-xs text-slate-500 @if (($match['gender'] ?? null) === 'female') border-rose-400 @elseif (($match['gender'] ?? null) === 'male') border-sky-400 @else border-transparent @endif">
                            <span class="inline-flex items-center gap-1">
                                @svg('lucide-clock', 'inline h-3.5 w-3.5'){{ $match['time'] }}
                            </span>
                            <span class="mx-1.5 text-slate-300">·</span>
                            <span class="inline-flex items-center gap-1">
                                @svg('lucide-calendar-days', 'inline h-3.5 w-3.5'){{ $match['date'] }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-3 py-2">
                            <span class="font-semibold @if ($match['winner'] === 'team1') text-emerald-600 @else text-brand-900 @endif">{{ $match['team1_name'] }}</span>
                            <span class="px-1.5 text-slate-300">—</span>
                            <span class="font-semibold @if ($match['winner'] === 'team2') text-emerald-600 @else text-brand-900 @endif">{{ $match['team2_name'] }}</span>
                        </td>
                        <td class="whitespace-nowrap px-3 py-2 text-center">
                            <span class="inline-block rounded-lg border border-slate-200 px-2 py-0.5 text-sm font-bold text-brand-800">{{ $match['score'] }}</span>
                        </td>
                        <td class="whitespace-nowrap px-3 py-2 text-xs text-slate-500">{{ $match['sets'] }}</td>
                        <td class="whitespace-nowrap px-6 py-2 text-right text-sm font-medium text-brand-700">
                            <x-tournament-gender-badge :gender="$match['gender'] ?? null" />
                            <span class="inline-block max-w-[320px] align-middle truncate" title="{{ $match['tournament'] }}">{{ $match['tournament'] }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">Нет данных о прошедших матчах</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination-prev-next :paginator="$pastMatches" page-name="past_page" />
    </div>
</x-card>
