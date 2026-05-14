@extends('layouts.app')

@section('title', 'Hapus Transaksi - Toko Flora')
@section('page_title', 'Hapus Transaksi')

@section('content')
    <div class="space-y-6">
        <div>
            <p class="eyebrow">Koreksi transaksi</p>
            <h2 class="page-heading">Hapus Riwayat Transaksi</h2>
            <p class="page-subtitle">Saat transaksi dihapus, stok produk akan dikembalikan sesuai jenis transaksi.</p>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="panel p-0">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Produk</th>
                            <th>Jumlah</th>
                            <th>Jenis</th>
                            <th>Total Harga</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $t)
                            <tr>
                                <td>{{ $t->id_transaksi }}</td>
                                <td class="font-semibold text-slate-950">{{ optional($t->product)->nama_product ?? 'Produk terhapus' }}</td>
                                <td>{{ $t->jumlah }}</td>
                                <td><span class="badge">{{ $t->jenis }}</span></td>
                                <td>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                                <td>{{ \Carbon\Carbon::parse($t->tanggal)->format('d M Y') }}</td>
                                <td>
                                    <button type="button" onclick="showConfirm({{ $t->id_transaksi }})" class="btn-danger-sm">Hapus</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-slate-500">Tidak ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="confirmModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/45 p-4">
        <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-2xl">
            <h2 class="text-xl font-bold text-slate-950">Hapus transaksi ini?</h2>
            <p class="mt-2 text-sm text-slate-500">Aksi ini akan mengembalikan stok produk sesuai jumlah transaksi.</p>
            <div class="mt-5 flex justify-end gap-3">
                <button type="button" onclick="hideConfirm()" class="btn-secondary">Batal</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function showConfirm(id) {
        document.getElementById('deleteForm').action = `/transactions/${id}`;
        document.getElementById('confirmModal').classList.remove('hidden');
        document.getElementById('confirmModal').classList.add('flex');
    }

    function hideConfirm() {
        document.getElementById('confirmModal').classList.add('hidden');
        document.getElementById('confirmModal').classList.remove('flex');
    }
</script>
@endpush
