@props(['label'])

<div {{ $attributes->merge(['class' => 'flex aspect-[4/3] items-center justify-center rounded-xl bg-ink/5']) }}>
    <span aria-hidden="true"
        class="font-serif text-6xl font-semibold text-ink/30">{{ mb_strtoupper(mb_substr($label->product, 0, 1)) }}</span>
</div>