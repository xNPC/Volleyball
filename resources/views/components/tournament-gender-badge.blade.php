@props(['gender' => null])

@if ($gender === 'female')
    <span {{ $attributes->merge(['class' => 'mr-1.5 inline-flex h-4 w-4 items-center justify-center rounded bg-rose-100 align-middle text-[10px] font-bold text-rose-600']) }}
          title="Женский турнир">Ж</span>
@elseif ($gender === 'male')
    <span {{ $attributes->merge(['class' => 'mr-1.5 inline-flex h-4 w-4 items-center justify-center rounded bg-sky-100 align-middle text-[10px] font-bold text-sky-600']) }}
          title="Мужской турнир">М</span>
@endif
