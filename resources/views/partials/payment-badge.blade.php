@if($order->paid_at)<span class="status-badge status-badge--lunas">Lunas</span>
@elseif($order->isPayable())<span class="status-badge status-badge--belum-bayar">Belum Dibayar</span>@endif
