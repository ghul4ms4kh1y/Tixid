<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CinemaExport;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Model::all() => mengambil semua data di model
        $cinemas = Cinema::all();
        //compact()
        return view('admin.cinema.index', compact('cinemas'));
    }


    public function datatables()
    {
        $cinemas = Cinema::query();
        //DataTable::of($cinema) -> mengambil data dari query model cinema, keseluruhan field
        // addColumn -> menambahkan column yang bukan bagian dari field cinemas, biasanya digunakan untuk button atau field yang nilainya akan diolah / manipulasi
        // addIndexColumn -> mengambil index data , mulai dari 1
        return DataTables::of($cinemas)
        ->addIndexColumn()
        ->addColumn('action', function ($cinema) {
            $btnEdit = '<a href="' . route('admin.cinemas.edit', $cinema->id) . '" class="btn btn-secondary">Edit</a>';

            $btnDelete = '
            <form action="' . route('admin.cinemas.delete', $cinema->id) . '" method="POST"> ' .
                @csrf_field() .
                @method_field('DELETE') . '
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>';

            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnEdit . $btnDelete . '</div>';
        })
        ->rawColumns(['action'])
        ->make(true);
        //rawColumn -> mendaftarkan column yang baru dibuat pada addColumn
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.cinema.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)//menampilkan banyak data
    {
        //
        $request->validate([
            'name' => 'required',
            "location" => 'required|min:10'
        ],[
            'name.required' => 'Nama Bioskop harus diisi',
            'location.required' => 'Lokasi harus diisi',
            'location.min' => 'Lokasi diisi minimal 10 karakter',
        ]);
        $createData = Cinema::create([
            'name' => $request->name,
            'location' => $request->location
        ]);
        if ($createData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil membuat data baru!');
        }else {
            return redirect()->back()->with('Error', 'Silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //edit($id) => $id dari {$id} di route edit
        //Cinema::find() => mencari data di table cinemas berdasarkan id
        $cinema = Cinema::find($id);
        //dd() => cek data
        // dd($cinema->toArray());
        return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //(Request $request, $id) : Request $reqest (ambil data forum), $id ambil parameter placeholder {$id} dari route
        $request->validate([
            'name' => 'required',
            'location' => 'required|min:10'
        ],[
            'name.required' => 'Nama Bioskop harus diisi',
            'location.required' => 'Lokasi harus diisi',
            'location.min' => 'Lokasi diisi minimal 10 karakter',
        ]);

        //where("id", $id) -> sebelum diupdate wajib cari datanya, untuk mencarinya salah satunya dengan where
        //format-> where('field_di_fillable', $sumber data)
        $updateData = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location' => $request->location
        ]);
        if ($updateData) {
            return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengubah data!');
        }else {
            return redirect()->back()->with('error', "Silahkan coba lagi");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //count() : menghitung jumlah data yang didapat
        $schedules = Schedule::where('cinema_id', $id)->count();
        if($schedules) {
            return redirect()->route('admin.cinemas.index')->with('error', 'Tidak dapat menghapus data bioskop! Data tertaut dengan jadwal tayang');
        }

        Cinema::where('id', $id)->delete();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil menghapus data!');
    }

    public function trash()
    {
        $cinemaTrash = Cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemaTrash'));
    }

    public function restore($id)
    {
        $cinema = Cinema::onlyTrashed()->find($id);
        // restore()
        $cinema->restore();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $cinema = Cinema::onlyTrashed()->find($id);
        // forceDelete() -> menghapus data secara permanent
        $cinema->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus permanent!');
    }

    public function export()
    {
        //
        //
        $fileName = "data-bioskop.xlsx";
        //
        return Excel::download(new CinemaExport, $fileName);
    }

    public function cinemaList()
    {
        $cinemas = Cinema::all();
        return view( 'schedule.cinemas', compact('cinemas'));
    }

    public function cinemaSchedules($cinema_id)
    {
        // whereHas('namarelasi', function($q) {...} : argumen 1 (nama relasi) wajib, argumen 2 (func untuk filter pada relasi) optimal)
        // whereHas('namarelasi') -> Movie::whereHas('schedules') mengambil data film hanya yang memiliki relasi (memiliki data) schedules
        // whereHas('namarelasi', function($q) {...}) -> Schedule::whereHas('movie', function($q) {$q->where('actived',1)}) mengambil data schedule hanya yang memiliki relasi (memiliki data) movie dan nilai actived pada movienya 1
        // whereHas : mencari di relasi kalo with untuk mengurutkan
        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function($q)
        {
            $q->where('actived', 1);
        })->get();
        return view( 'schedule.cinema-schedules', compact('schedules'));

    }
}
