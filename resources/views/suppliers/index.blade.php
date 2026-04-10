@extends('layouts.app')
@section('title', 'Supplier')
@section('subtitle', 'Kelola daftar supplier')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h3 class="text-lg font-semibold">{{ $suppliers->count() }} Supplier</h3>
        <button onclick="showModal('addSupplierModal')" class="btn-primary flex items-center gap-2">
            <i data-lucide="plus" class="h-4 w-4"></i> Tambah Supplier
        </button>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kontak</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $supplier)
                <tr>
                    <td class="font-medium">{{ $supplier->nama }}</td>
                    <td>{{ $supplier->contact ?? '-' }}</td>
                    <td>{{ $supplier->alamat ?? '-' }}</td>
                    <td>
                        <div class="flex items-center gap-1">
                            <button onclick="editSupplier({{ $supplier->toJson() }})" class="p-1.5 rounded hover:bg-secondary" title="Edit">
                                <i data-lucide="pencil" class="h-4 w-4"></i>
                            </button>
                            <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" onsubmit="return confirm('Yakin?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 rounded hover:bg-destructive/20 text-destructive" title="Hapus">
                                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted-foreground py-8">Belum ada supplier.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Add Modal --}}
<div id="addSupplierModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Tambah Supplier</h3>
            <button onclick="hideModal('addSupplierModal')" class="p-1 rounded hover:bg-secondary"><i data-lucide="x" class="h-5 w-5"></i></button>
        </div>
        <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="form-label">Nama Supplier *</label>
                <input type="text" name="nama" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Kontak</label>
                <input type="text" name="contact" class="form-input">
            </div>
            <div>
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-input" rows="2"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="hideModal('addSupplierModal')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Modal --}}
<div id="editSupplierModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Edit Supplier</h3>
            <button onclick="hideModal('editSupplierModal')" class="p-1 rounded hover:bg-secondary"><i data-lucide="x" class="h-5 w-5"></i></button>
        </div>
        <form id="editSupplierForm" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="form-label">Nama Supplier *</label>
                <input type="text" name="nama" id="edit_s_nama" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Kontak</label>
                <input type="text" name="contact" id="edit_s_contact" class="form-input">
            </div>
            <div>
                <label class="form-label">Alamat</label>
                <textarea name="alamat" id="edit_s_alamat" class="form-input" rows="2"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="hideModal('editSupplierModal')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function editSupplier(s) {
    document.getElementById('editSupplierForm').action = '/suppliers/' + s.id;
    document.getElementById('edit_s_nama').value = s.nama || '';
    document.getElementById('edit_s_contact').value = s.contact || '';
    document.getElementById('edit_s_alamat').value = s.alamat || '';
    showModal('editSupplierModal');
}
</script>
@endpush
@endsection
