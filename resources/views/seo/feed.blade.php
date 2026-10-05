{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>{{ config('portal.name') }} — {{ config('portal.tagline') }}</title>
        <link>{{ url('/') }}</link>
        <atom:link href="{{ route('feed') }}" rel="self" type="application/rss+xml" />
        <description>Vagas home office verificadas, com link direto para a candidatura oficial.</description>
        <language>pt-BR</language>
@foreach ($jobs as $job)
        <item>
            <title>{{ $job->title }}</title>
            <link>{{ $job->url() }}</link>
            <guid isPermaLink="true">{{ $job->url() }}</guid>
            <pubDate>{{ $job->published_at->toRfc2822String() }}</pubDate>
            <description>{{ $job->seoDescription() }}</description>
        </item>
@endforeach
    </channel>
</rss>
