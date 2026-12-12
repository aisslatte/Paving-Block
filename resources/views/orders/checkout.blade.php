@extends('layouts.app')
@section('title', 'Ajukan Pesanan')
@push('head')<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">@endpush
@section('content')
<div class="mx-auto max-w-5xl px-4 py-10">
    <h1 class="h-display text-4xl">Ajukan Pesanan</h1>
    <p class="mt-1 text-stone-600">Tandai titik lokasi pemasangan agar tim survei tidak salah alamat.</p>
    <form method="post" action="{{ route('orders.store') }}" class="mt-6 grid gap-6 lg:grid-cols-5">@csrf
        <div class="card grid gap-4 p-5 lg:col-span-3">
            <div><label class="label">Alamat lengkap</label><textarea class="input" rows="2" name="address" required placeholder="Jalan, nomor, RT/RW, kelurahan…">{{ old('address') }}</textarea></div>
            <div>
                <div class="mb-1 flex items-center justify-between"><label class="label !mb-0">Titik lokasi (klik peta)</label>
                    <button type="button" id="locate" class="text-xs font-bold text-terra-600">📍 Gunakan lokasi saya</button></div>
                <div id="map" class="h-72 rounded-xl ring-1 ring-stone-300"></div>
                <input type="hidden" name="lat" id="lat" value="{{ old('lat') }}"><input type="hidden" name="lng" id="lng" value="{{ old('lng') }}">
                <div id="coord" class="mt-1 text-xs text-stone-500">Belum ada titik dipilih.</div>
            </div>
            <div><label class="label">Catatan (opsional)</label><textarea class="input" rows="2" name="note" placeholder="Mis. akses masuk, kondisi tanah…">{{ old('note') }}</textarea></div>
        </div>
        <aside class="card h-fit p-5 lg:col-span-2">
            <div class="font-bold">Isi pesanan</div>
            @php $mat = 0; $tot = 0; @endphp
            <div class="mt-3 grid gap-2 text-sm">
                @foreach ($cart as $pid => $area) @php $p = $products[$pid] ?? null; if (!$p) continue; $mat += $area * $p->base_price; $tot += $area; @endphp
                    <div class="flex justify-between gap-2"><span>{{ $p->name }} <span class="text-stone-400">× {{ $area }} m²</span></span><b>@rp($area * $p->base_price)</b></div>
                @endforeach
                <div class="flex justify-between border-t pt-2"><span>Ongkir</span><b>@rp(config('paving.shipping_fee'))</b></div>
                <div class="flex justify-between"><span>Biaya pasang</span><b>@rp($tot * config('paving.install_per_m2'))</b></div>
                <div class="flex justify-between border-t pt-2 text-base"><span>Estimasi total</span><b class="text-terra-700">@rp($mat + config('paving.shipping_fee') + $tot * config('paving.install_per_m2'))</b></div>
            </div>
            <div class="mt-4 rounded-xl bg-amber-50 p-3 text-xs text-amber-900">Angka ini estimasi dari perkiraan luas Anda. Tim akan survei dan mengukur lokasi, lalu harga final dinego bersama.</div>
            <button class="btn btn-primary mt-4 w-full">Ajukan Pesanan</button>
        </aside>
    </form>
</div>
@endsection
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const start = [{{ old('lat', 0.5071) }}, {{ old('lng', 101.4478) }}];
const map = L.map('map').setView(start, 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);
let marker = null;
function setPoint(lat, lng) {
    if (marker) marker.setLatLng([lat, lng]); else marker = L.marker([lat, lng]).addTo(map);
    document.getElementById('lat').value = lat.toFixed(7); document.getElementById('lng').value = lng.toFixed(7);
    document.getElementById('coord').textContent = `Titik: ${lat.toFixed(5)}, ${lng.toFixed(5)}`;
}
map.on('click', e => setPoint(e.latlng.lat, e.latlng.lng));
@if (old('lat')) setPoint({{ (float) old('lat') }}, {{ (float) old('lng') }}); @endif
document.getElementById('locate').onclick = () => navigator.geolocation?.getCurrentPosition(p => { setPoint(p.coords.latitude, p.coords.longitude); map.setView([p.coords.latitude, p.coords.longitude], 17); }, () => alert('Izin lokasi ditolak. Klik langsung pada peta.'));
</script>
@endpush
