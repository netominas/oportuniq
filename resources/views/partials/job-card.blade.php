@php $open = $job->isOpen(); @endphp
<article class="job-card {{ $open ? '' : 'is-closed' }}">
    <div class="job-card-logo" aria-hidden="true">
        @if ($job->company?->logo_url)
            <img src="{{ $job->company->logo_url }}" alt="" width="48" height="48" loading="lazy">
        @else
            <span>{{ $job->company?->initials() ?? 'IQ' }}</span>
        @endif
    </div>
    <div class="job-card-body">
        <h3 class="job-card-title"><a href="{{ $job->url() }}">{{ $job->title }}</a></h3>
        <p class="job-card-meta">
            @if ($job->company)<span>{{ $job->company->name }}</span>@endif
            <span>{{ $job->employmentLabel() }}</span>
            @if ($salary = $job->salaryLabel())<span class="salary">{{ $salary }}</span>@endif
        </p>
        <p class="job-card-tags">
            @if (! $open)
                <span class="tag tag-closed">Encerrada</span>
            @else
                <span class="tag tag-remote">100% remoto</span>
            @endif
            @if ($job->category)<span class="tag">{{ $job->category->name }}</span>@endif
            @if ($job->published_at)<time datetime="{{ $job->published_at->toDateString() }}">{{ $job->published_at->format('d/m/Y') }}</time>@endif
        </p>
    </div>
</article>
