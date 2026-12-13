{{--
    Timeline pelacakan pesanan.
    $order  : Order dengan relasi shipmentEvents
    $public : true = halaman lacak publik (sembunyikan data pribadi)
--}}
@php
    $public = $public ?? false;
    $events = $order->trackingHistory();
    $stages = \App\Models\ShipmentEvent::STAGES;
    $steps = $order->trackingSteps();
    $cancelled = $order->status === 'dibatalkan';
@endphp
<div class="surface tracking">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
        <div>
            <span class="eyebrow eyebrow--start">Lacak Pesanan</span>
            <h2 class="h5 mt-2 mb-0">{{ $order->journeyLabel() }}</h2>
        </div>
        @if($order->tracking_number)
            <div class="tracking__resi text-md-end">
                <span class="small text-muted-warm d-block">{{ $order->courierLabel() }}</span>
                <strong class="font-monospace" data-copy-text="{{ $order->tracking_number }}">{{ $order->tracking_number }}</strong>
                <button class="btn btn-link btn-sm p-0 ms-1 no-print" type="button" data-copy="{{ $order->tracking_number }}" aria-label="Salin nomor resi"><i class="bi bi-copy"></i></button>
                @if($order->courierEta() && ! $order->delivered_at)<span class="small text-muted-warm d-block">Estimasi tiba {{ $order->courierEta() }}</span>@endif
            </div>
        @endif
    </div>

    @if($cancelled)
        <div class="alert alert-light border rounded-4 small mb-4"><i class="bi bi-x-circle text-danger me-1"></i>Pesanan ini dibatalkan{{ $order->paid_at ? ', dana dikembalikan (simulasi).' : '.' }}</div>
    @else
        {{-- Progress bar tahapan --}}
        <ol class="tracking-steps" aria-label="Tahapan pengiriman">
            @foreach($steps as $step)
                <li class="tracking-steps__item {{ $step['done'] ? 'is-done' : '' }} {{ $step['current'] ? 'is-current' : '' }}" @if($step['current']) aria-current="step" @endif>
                    <span class="tracking-steps__icon"><i class="bi {{ $step['icon'] }}"></i></span>
                    <span class="tracking-steps__label">{{ $step['label'] }}</span>
                </li>
            @endforeach
        </ol>
    @endif

    {{-- Riwayat perjalanan, terbaru di atas --}}
    <h3 class="h6 font-display text-uppercase mt-4 mb-3">Riwayat Perjalanan</h3>
    <ul class="tracking-log">
        @foreach($events as $event)
            <li class="tracking-log__item {{ $loop->first ? 'is-latest' : '' }}">
                <span class="tracking-log__dot"><i class="bi {{ $stages[$event->stage]['icon'] ?? 'bi-dot' }}"></i></span>
                <div>
                    <p class="tracking-log__title mb-0">{{ $stages[$event->stage]['label'] ?? ucfirst($event->stage) }}@if($event->location) <span class="text-muted-warm fw-normal">· {{ $event->location }}</span>@endif</p>
                    <p class="tracking-log__text mb-0">{{ $public ? ($stages[$event->stage]['text'] ?? '') : $event->description }}</p>
                    <time class="tracking-log__time" datetime="{{ $event->happened_at->toIso8601String() }}">{{ $event->happened_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }} WIB</time>
                </div>
            </li>
        @endforeach
    </ul>
</div>
