@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promos.index')}}" class="btn btn-secondary">Kembali</a>
        </div>
        <h5 class="mt-3">Data Sampah Promo</h5>
        <table class="table table-bordered ">
             {{-- jika ingin seperti sebelumnya hapus class di tr nya --}}
            <tr class="text-center">
                <th>No</th>
                <th>Kode Promo</th>
                <th>Total Potongan</th>
                <th>Aksi</th>
            </tr>
            @foreach ($promoTrash as $index => $item)
                <tr>
                    <th>{{ $index+1 }}</th>
                    <th>{{ $item['promo_code'] }}</th>
                    {{-- tipe dan jumlah potongan disatukan pake if kayaknya --}}
                    {{-- <th>{{ $item[''] }}</th> --}}
                    @if ($item['type'] == 'percent')
                        <th>{{ $item['discount'] }}%</th>
                    @else
                        <th>Rp.{{ number_format($item['discount'], 0, ',', '.') }}</th>
                    @endif
                    {{-- jika ingin tombol seperti yang awal, hapus justify-content-center di classnya dan class di tombol edit --}}
                    <th class="d-flex justify-content-center">
                        <form action="{{ route('staff.promos.restore', $item->id)}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success ms-2">Kembalikan</button>
                        </form>
                        <form action="{{ route('staff.promos.delete-permanent', $item->id)}}" method="POST">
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
