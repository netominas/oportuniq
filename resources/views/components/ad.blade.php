@props(['position' => 'in_article'])
@php
    $client = config('portal.adsense.client');
    $slotId = config('portal.adsense.slots.'.$position);
@endphp
@if ($client && $slotId)
    <div class="ad ad-{{ $position }}" aria-label="Publicidade">
        <span class="ad-label">Publicidade</span>
        <ins class="adsbygoogle" style="display:block" data-ad-client="{{ $client }}" data-ad-slot="{{ $slotId }}" data-ad-format="auto" data-full-width-responsive="true"></ins>
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
    </div>
@endif
