@extends('layouts.app')

@section('title', 'Manajemen Pengguna — Panel Admin | Kriya Banua')

@section('content')
<section class="sec">
    <div class="container">
        <div class="sec-head">
            <div>
                <span class="tag tag-blue">Manajemen Status Akun Pengguna (FR-07)</span>
                <h1 style="margin:6px 0 0">Daftar Akun Pengguna</h1>
            </div>
            <div class="nav-row">
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm {{ !request('role') ? 'btn-secondary' : 'btn-outline' }}">Semua Peran</a>
                <a href="{{ route('admin.users.index', ['role' => 'seller']) }}" class="btn btn-sm {{ request('role') === 'seller' ? 'btn-secondary' : 'btn-outline' }}">Penjual</a>
                <a href="{{ route('admin.users.index', ['role' => 'buyer']) }}" class="btn btn-sm {{ request('role') === 'buyer' ? 'btn-secondary' : 'btn-outline' }}">Pembeli</a>
                <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="btn btn-sm {{ request('role') === 'admin' ? 'btn-secondary' : 'btn-outline' }}">Admin</a>
            </div>
        </div>

        <div class="card">
            <div class="table-wrap">
                <table class="data-tbl">
                    <tr><th>Nama & Email</th><th>Peran</th><th>Toko Terkait</th><th>Status Akun</th><th>Tindakan</th></tr>
                    @foreach($users as $u)
                        <tr>
                            <td><b>{{ $u->name }}</b><br><small style="color:var(--muted)">{{ $u->email }}</small></td>
                            <td><span class="tag tag-blue">{{ $u->role }}</span></td>
                            <td>{{ $u->store?->name ?? '-' }}</td>
                            <td>
                                <span class="tag {{ $u->is_active ? 'tag-green' : 'tag-red' }}">
                                    {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                @if($u->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggle', $u) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $u->is_active ? 'btn-danger' : 'btn-success' }}">
                                            {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @else
                                    <small style="color:var(--muted)">Akun Anda</small>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>

            <div style="margin-top:18px">
                {{ $users->links('pagination::simple-default') }}
            </div>
        </div>
    </div>
</section>
@endsection
