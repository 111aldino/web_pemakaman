@extends('layouts.app')

@section('title', 'Retribusi')
@section('page-title', 'Retribusi')

@section('content')
<div class="page-head">
  <div>
    <h2>Retribusi</h2>
    <p>Tagihan tahunan per lahan. Pembayaran dicatat manual oleh petugas (tanpa payment gateway).</p>
  </div>
  <form method="POST" action="{{ route('admin.retribusi.terbitkan') }}" style="display:flex;gap:8px;align-items:center">
    @csrf
    <input type="number" name="tahun" value="{{ now()->year }}" min="2000" max="2100" style="width:100px;font-family:inherit;font-size:13px;border:1px solid var(--border);border-radius:9px;padding:8px 11px;background:#fff">
    <button type="submit" class="btn btn-primary">Terbitkan Retribusi Tahunan</button>
  </form>
</div>

<form class="toolbar" method="GET" action="{{ route('admin.retribusi.index') }}">
  <select name="tahun">
    <option value="">Semua tahun</option>
    @foreach ($tahunList as $t)
      <option value="{{ $t }}" @selected(request('tahun') == $t)>{{ $t }}</option>
    @endforeach
  </select>
  <select name="status">
    <option value="">Semua status</option>
    <option value="belum" @selected(request('status') === 'belum')>Belum lunas</option>
    <option value="lunas" @selected(request('status') === 'lunas')>Lunas</option>
    <option value="tunggakan" @selected(request('status') === 'tunggakan')>Tunggakan</option>
  </select>
  <input type="text" name="q" placeholder="Nama jenazah..." value="{{ request('q') }}">
  <button type="submit" class="btn btn-dark btn-sm">Saring</button>
  <a class="btn btn-ghost btn-sm" href="{{ route('admin.retribusi.index') }}">Atur ulang</a>
</form>

<div class="card">
  @if ($retribusi->isEmpty())
    <div class="empty">Tidak ada retribusi yang cocok dengan saringan.</div>
  @else
    <table>
      <thead>
        <tr><th>Lahan</th><th>Jenazah</th><th>Tahun</th><th>Nominal</th><th>Jatuh Tempo</th><th>Status</th><th>Pembayaran</th><th style="text-align:right">Aksi</th></tr>
      </thead>
      <tbody>
        @foreach ($retribusi as $r)
          <tr>
            <td><span class="code">{{ $r->lahanMakam->label() }}</span></td>
            <td>{{ $r->lahanMakam->jenazah?->nama ?? '-' }}</td>
            <td class="num">{{ $r->tahun }}</td>
            <td class="num">Rp {{ number_format($r->nominal, 0, ',', '.') }}</td>
            <td>{{ $r->jatuh_tempo->translatedFormat('j M Y') }}</td>
            <td>
              @if ($r->status === 'lunas')<span class="pill ok">Lunas</span>
              @elseif ($r->isTunggakan())<span class="pill bad">Tunggakan</span>
              @else<span class="pill wait">Belum lunas</span>@endif
            </td>
            <td>
              @if ($r->status === 'lunas')
                {{ $r->tgl_bayar->translatedFormat('j M Y') }}<br>
                <span style="font-size:11.5px;color:#94A3B8">oleh {{ $r->dibayar_oleh }}</span>
              @else
                —
              @endif
            </td>
            <td style="text-align:right;white-space:nowrap">
              @can('catatBayar', $r)
                <button type="button" class="btn btn-green btn-sm" onclick="document.getElementById('bayar-{{ $r->id }}').style.display='block'">Catat Bayar</button>
              @endcan
              @can('delete', $r)
                <form method="POST" action="{{ route('admin.retribusi.destroy', $r) }}" style="display:inline" onsubmit="return confirm('Hapus tagihan ini?')">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                </form>
              @endcan
              @can('catatBayar', $r)
                <form id="bayar-{{ $r->id }}" method="POST" action="{{ route('admin.retribusi.bayar', $r) }}" style="display:none;margin-top:8px;text-align:left">
                  @csrf
                  <input type="date" name="tgl_bayar" value="{{ now()->format('Y-m-d') }}" required style="width:100%;margin-bottom:6px;font-family:inherit;font-size:12.5px;border:1px solid var(--border);border-radius:8px;padding:7px 9px">
                  <input type="text" name="dibayar_oleh" placeholder="Nama pembayar" required style="width:100%;margin-bottom:6px;font-family:inherit;font-size:12.5px;border:1px solid var(--border);border-radius:8px;padding:7px 9px">
                  <button type="submit" class="btn btn-green btn-sm" style="width:100%;justify-content:center">Simpan Lunas</button>
                </form>
              @endcan
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
    {{ $retribusi->links() }}
  @endif
</div>
@endsection
