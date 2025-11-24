@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.users.index')}}" class="btn btn-secondary">Kembali</a>
        </div>
        <h5 class="mt-3">Data Sampah Pengguna (Admin & Staf)</h5>
        <table class="table table-bordered ">
             {{-- jika ingin seperti sebelumnya hapus class di tr nya --}}
            <tr class="text-center">
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            @foreach ($userTrash as $index => $item)
                <tr>
                    <th>{{ $index+1 }}</th>
                    <th>{{ $item['name'] }}</th>
                    <th>{{ $item['email'] }}</th>
                    <th class="fw-bold" style="font-size: 0,5">
                        @if ($item['role'] == 'admin')
                            <span class="alert alert-primary py-1 px-2 m-0 d-inline-block">admin</span>
                        @elseif ($item['role'] == 'staff')
                            <span class="alert alert-success py-1 px-2 m-0 d-inline-block">staff</span>
                        @endif
                    </th>
                    {{-- jika ingin tombol seperti yang awal, hapus justify-content-center di classnya dan class di tombol edit --}}
                    <th class="d-flex justify-content-center">
                        <form action="{{ route('admin.users.restore', $item->id)}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success ms-2">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.users.delete-permanent', $item->id)}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger ms-2">Hapus</button>
                        </form>
                    </th>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
