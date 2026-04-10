@extends('layouts.app')
@section('title', 'Pengguna')
@section('subtitle', 'Kelola pengguna sistem')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <h3 class="text-lg font-semibold">{{ $users->count() }} Pengguna</h3>
        <button onclick="showModal('addUserModal')" class="btn-primary flex items-center gap-2">
            <i data-lucide="plus" class="h-4 w-4"></i> Tambah User
        </button>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td class="font-medium">{{ $user->nama }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge {{ $user->role === 'owner' ? 'badge-primary' : 'badge-success' }}">{{ ucfirst($user->role) }}</span>
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            <button onclick="editUser({{ $user->toJson() }})" class="p-1.5 rounded hover:bg-secondary" title="Edit">
                                <i data-lucide="pencil" class="h-4 w-4"></i>
                            </button>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Yakin?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 rounded hover:bg-destructive/20 text-destructive" title="Hapus">
                                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Add Modal --}}
<div id="addUserModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Tambah User</h3>
            <button onclick="hideModal('addUserModal')" class="p-1 rounded hover:bg-secondary"><i data-lucide="x" class="h-5 w-5"></i></button>
        </div>
        <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="form-label">Nama *</label>
                <input type="text" name="nama" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-input" required>
            </div>
            <div>
                <label class="form-label">Password *</label>
                <input type="password" name="password" class="form-input" required minlength="6">
            </div>
            <div>
                <label class="form-label">Role *</label>
                <select name="role" class="form-input" required>
                    <option value="admin">Admin</option>
                    <option value="owner">Owner</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="hideModal('addUserModal')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Modal --}}
<div id="editUserModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold">Edit User</h3>
            <button onclick="hideModal('editUserModal')" class="p-1 rounded hover:bg-secondary"><i data-lucide="x" class="h-5 w-5"></i></button>
        </div>
        <form id="editUserForm" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="form-label">Nama</label>
                <input type="text" name="nama" id="edit_u_nama" class="form-input">
            </div>
            <div>
                <label class="form-label">Email</label>
                <input type="email" name="email" id="edit_u_email" class="form-input">
            </div>
            <div>
                <label class="form-label">Password Baru (kosongkan jika tidak diubah)</label>
                <input type="password" name="password" class="form-input" minlength="6">
            </div>
            <div>
                <label class="form-label">Role</label>
                <select name="role" id="edit_u_role" class="form-input">
                    <option value="admin">Admin</option>
                    <option value="owner">Owner</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="hideModal('editUserModal')" class="btn-secondary">Batal</button>
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function editUser(u) {
    document.getElementById('editUserForm').action = '/users/' + u.id;
    document.getElementById('edit_u_nama').value = u.nama || '';
    document.getElementById('edit_u_email').value = u.email || '';
    document.getElementById('edit_u_role').value = u.role || 'admin';
    showModal('editUserModal');
}
</script>
@endpush
@endsection
