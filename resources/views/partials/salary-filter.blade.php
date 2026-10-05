@php
    $current = request('salario');
    $options = ['' => 'Todas', 'com-salario' => 'Com salário divulgado']
        + collect(\App\Models\JobPost::SALARY_RANGES)->map(fn ($r) => $r['label'])->all()
        + ['sem-salario' => 'Salário não divulgado'];
@endphp
<nav class="filter-chips" aria-label="Filtrar por salário">
    <span class="filter-label">Salário:</span>
    @foreach ($options as $value => $text)
        <a href="{{ $value === '' ? $filterBase : $filterBase.'?salario='.$value }}"
           @class(['chip', 'is-active' => ($current ?? '') === $value])
           @if (($current ?? '') === $value) aria-current="true" @endif
           rel="nofollow">{{ $text }}</a>
    @endforeach
</nav>
