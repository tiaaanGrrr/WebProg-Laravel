{{-- Kop yang hanya muncul saat halaman dicetak / disimpan sebagai PDF --}}
<div class="print-head">
    <strong>{{ config('toko.nama') }}</strong>
    <span>@yield('print_title')<br>Dicetak {{ now()->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB</span>
</div>
