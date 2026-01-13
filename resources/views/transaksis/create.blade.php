{{-- resources/views/transaksis/create.blade.php --}}
@if(auth()->check() && auth()->user()->isAdmin())
    @extends('layouts.admin')
@else
    @extends('layouts.pelanggan')
@endif

@section('title', 'Transaksi Baru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 text-gray-800">Transaksi Sewa Kostum Baru</h1>
    <a href="{{ route('transaksis.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form action="{{ route('transaksis.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Pelanggan</label>
                    <select name="pelanggan_id" class="form-control @error('pelanggan_id') is-invalid @enderror" required>
                        <option value="">Pilih Pelanggan</option>
                        @foreach(\App\Models\Pelanggan::all() as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }} - {{ $p->no_hp }}</option>
                        @endforeach
                    </select>
                    @error('pelanggan_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Tanggal Sewa</label>
                    <input type="date" name="tanggal_sewa" class="form-control" value="{{ old('tanggal_sewa', now()->format('Y-m-d')) }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Jatuh Tempo (Lama Sewa)</label>
                    <input type="number" name="lama_sewa" class="form-control" value="1" min="1" required> hari
                </div>
                <div class="mb-3">
                    <label>Metode Pembayaran <span class="text-danger">*</span></label>
                    <select name="metode_pembayaran" class="form-control" required>
                        <option value="">Pilih Metode</option>
                        <option value="cash">Cash</option>
                        <option value="transfer">Transfer Bank</option>
                        <option value="e-wallet">E-Wallet (GoPay/OVO)</option>
                    </select>
                </div>
            </div>

            <hr>
            <h5>Pilih Kostum</h5>
            <div id="kostum-list">
                <div class="row kostum-row mb-3">
                    <div class="col-md-6">
                        <select name="kostum_id[]" class="form-control kostum-select" required>
                            <option value="">Pilih Kostum</option>
                            @foreach(\App\Models\Kostum::where('stok', '>', 0)->get() as $k)
                                <option value="{{ $k->id }}" data-harga="{{ $k->harga_sewa }}">
                                    {{ $k->nama_kostum }} (Stok: {{ $k->stok }} | Rp {{ number_format($k->harga_sewa,0,',','.') }}/hari)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="jumlah[]" class="form-control" placeholder="Jumlah" min="1" required>
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-danger remove-row">-</button>
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-success mb-3" id="add-row">+ Tambah Kostum</button>

            <div class="text-end">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-save"></i> Simpan Transaksi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('add-row').addEventListener('click', function() {
    const list = document.getElementById('kostum-list');
    const row = list.children[0].cloneNode(true);
    row.querySelectorAll('input, select').forEach(el => el.value = '');
    list.appendChild(row);
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-row') && document.querySelectorAll('.kostum-row').length > 1) {
        e.target.closest('.kostum-row').remove();
    }
});
</script>
@endsection