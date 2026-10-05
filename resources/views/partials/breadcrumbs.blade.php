<nav class="breadcrumbs" aria-label="Trilha de navegação">
    <ol>
        @foreach ($items as $label => $href)
            @if ($loop->last)
                <li aria-current="page">{{ $label }}</li>
            @else
                <li><a href="{{ $href }}">{{ $label }}</a></li>
            @endif
        @endforeach
    </ol>
</nav>
