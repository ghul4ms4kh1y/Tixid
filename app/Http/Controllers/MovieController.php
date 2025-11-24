<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Model::all() => mengambil semua data di model
        $movies = Movie::all();
        //compact()
        return view('admin.movie.index', compact('movies'));
    }

    public function chart()
    {
        $filmActive = Movie::where('actived', 1)->count(); // yang diperlukan hanya jumlah, count()
        $filmNonActive = Movie::where('actived', 0)->count();
        $data = [$filmActive, $filmNonActive];
        return response()->json([
            'data' => $data
        ]);
    }

    public function datatables()
    {
        $movies = Movie::query();
        //DataTable::of($movie) -> mengambil data dari query model movie, keseluruhan field
        // addColumn -> menambahkan column yang bukan bagian dari field movies, biasanya digunakan untuk button atau field yang nilainya akan diolah / manipulasi
        // addIndexColumn -> mengambil index data , mulai dari 1
        return DataTables::of($movies)
        ->addIndexColumn()
        ->addColumn('poster_img', function ($movie) {
            $url = asset('storage/' . $movie->poster);
            return '<img src="' . $url . '" width="70">';
        })
        ->addColumn('actived_badge', function($movie) {
            if($movie->actived) {
                return '<span class="badge badge-success">Aktif</span>';
            }else {
                return '<span class="badge badge-danger">Non-Aktif</span>';
            }
        })
        ->addColumn('action', function ($movie) {
            $btnDetail = '<button class="btn btn-secondary me-2" onclick=\'showModal(' . json_encode ($movie) . ')\'>Detail</button>';
            $btnEdit = '<a href="' .  route('admin.movies.edit', $movie->id) . '" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = '
            <form action="' . route('admin.movies.delete', $movie->id) . '" method="POST"> ' .
                @csrf_field() .
                @method_field('DELETE') . '
                <button type="submit" class="btn btn-danger me-2">Hapus</button>
            </form>';
            $btnNonAktif = '';
            if($movie->actived) {
                $btnNonAktif = '
                <form action="' . route('admin.movies.nonactive', $movie->id) . '" method="POST" class="me-2"> ' .
                    @csrf_field() .
                    @method_field('PATCH') . '
                    <button type="submit" class="btn btn-warning">Non-Aktif Film</button>
                </form>';

            }

            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnDetail . $btnEdit . $btnDelete . $btnNonAktif. '</div>';
        })
        ->rawColumns(['poster_img', 'actived_badge', 'action'])
        ->make(true);
        //rawColumn -> mendaftarkan column yang baru dibuat pada addColumn
    }

    public function home()
    {
        //where('field', 'operator', 'value') : mencari data
        //operator : = / < / <= / > /  >= / <> / !=
        //orderBy('field', 'ASC/DESC') : mengurutkan data
        //ASC : a-z, 0-9, terlama-terbaru. DESC : kebalikannya
        //limit(angka) : mengambil hanya beberapa data
        //
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->limit(3)->get();
        return view('home', compact('movies'));
    }

    public function homeMovies(Request $request)
    {
        ///ambil $request dari input search
        $nameMovie = $request->search_movie;
        // cek jika input nama="search_movie" tidak kosong
        if($nameMovie != "") {
            // LIKE : mencari data yang mengamdung teks tertentu
            // % didepan : mencari kata belakang, % dibelakang : mencari data didepan, % depan belakang : mencari di depan tengah belakang
            $movies = Movie::where('title', 'LIKE', '%'.$nameMovie.'%')->where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }else{
            $movies = Movie::where('actived', 1)->orderBy('created_at', 'DESC')->get();
        }

        return view('movies', compact('movies'));

    }

    public function movieSchedule($movie_id, Request $request)
    {

        $sortPrice = $request->sort_price;

        if($sortPrice){
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function ($q)
            use($sortPrice){
                //karna mau mengurutkan price , price di schedules. schedules itu ada di relasi jadi gunakan fungsi anonim ($q)
                //$q = query eloquent , mewakilkan model relasi (model schedule)
                $q->orderBy('price', $sortPrice);
            }, 'schedules.cinema'])->first();
        }else{
            //ambil data movie bersama schedule dan movie
            //karena movie adanya relasi dengan schedule bukan movie, jadi gunakan schedules.movie
            $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.movie'])->first();
            //schedules : mengambil relasi schedules
            //schedules.movie : ambil relasi movie3 dari schedules
            //first(): karna mau ambil 1 film
        }


        $sortAlfabet = $request->sort_alfabet;
        if($sortAlfabet == 'ASC'){
            //sort_alfabet akan mengurutkan dari nama yang ada di cinema . Pada $movie cinema ada di relasi 'schedules.cinema' posisi cinema sebagai relasi kedua . gunakan collection $movie untuk melakukan filter di relasi kedua
            $movie->schedules = $movie->schedules->sortBy(function($schedule) {
                return $schedule->cinema->name;
                //movie->schedules : collection (data dari variable $movie bagian relasi schedules)
                //sortBy : mengurutkan ASC dari collection , $schedules : mewakilkan data schedule
            })->values();//values() : mengambil ulang data collection yang sudah terdaftar
        }elseif($sortAlfabet == 'DESC'){
            //sortByDesc : mengurutkan DESC dari collection
            $movie->schedules = $movie->schedules->sortByDesc(function($schedule) {
                return $schedule->cinema->name;//diurutkan sesuai data ini
            })->values();
        }

        return view('schedule.detail', compact('movie'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
        'title' => 'required',
        'duration' => 'required',
        'genre' => 'required',
        'director' => 'required',
        'age_rating' => 'required',
        //mimes : memastikan ektensi (jenis file), yang diupdategt
        'poster' => 'required|mimes:jpg,jpeg,png,svg,webp',
        'description' => 'required|min:10'
        ],[
            'title.required' => 'Judul film harus diisi',
            'duration.required' => 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'director.required' => 'Sutradara film harus diisi',
            'age_rating.required' => 'Umur film harus diisi',
            'poster.mimes' => 'Poster film harus Berupa JPG/JPED/PNG/SVG/WEBP',
            'description.required' => 'Sinopsis film harus diisi',
            'description.min' => 'Sinopsis haarus diisi minimal 10 karakter',
        ]);
        //ambil file dari imput : $request->file('nama_file');
        $poster = $request->file('poster');
        //buat nama baru untuk file nya
        //format file baru yang diharapkan : <acak>-poster.jpg
        //getClientOriginalExtension(); : mengambil extensi yang diupload
        $namaFile = Str::random(10) . "-poster." . $poster->getClientOriginalExtension();
        //simpan file ke folder storage : storeAs("namasubfile", namafile, "visibility");
        $path = $poster->storeAs("poster", $namaFile, "public");

        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            //poster diisi dengan hasil storeAs(), hasil penyimpanan file di storage sebelumnya
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1
        ]);

        if($createData){
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil menambahkan data!');
        }else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');

        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Movie $movie, $id)
    {
        //edit($id) => $id dari {$id} di route edit
        //Movie::find() => mencari data di table movies berdasarkan id
        $movie = Movie::find($id);
        //dd() => cek data
        // dd($movie->toArray());
        return view('admin.movie.edit', compact('movie'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Movie $movie, $id)
    {
        //
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required',
            'description' => 'required|min:10',
            'poster' => 'mimes:jpg,jpeg,png,svg,webp'
        ],[
            'title.required' => 'Judul film harus diisi',
            'duration.required' => 'Durasi film harus diisi',
            'genre.required' => 'Genre film harus diisi',
            'director.required' => 'Sutradara film harus diisi',
            'age_rating.required' => 'Umur film harus diisi',
            'description.required' => 'Sinopsis film harus diisi',
            'description.min' => 'Sinopsis haarus diisi minimal 10 karakter',
            'poster.mimes' => 'Poster film harus Berupa JPG/JPED/PNG/SVG/WEBP',
        ]);
        //ambil data sebelumnya
        $movie = Movie::find($id);

        //jika input file poster diisi
        if ($request->hasFile('poster')) {
            $filePath = storage_path('app/public/' . $movie->poster);
            //jika file ada storage path tersebut
            if (file_exists($filePath)) {
                //untuk menghapus file lama
                unlink ($filePath);
            }
            $file = $request->file('poster');
            //buat nama baru untuk file
            $fileName = 'poster' . Str::random(10) . "." .
            $file->getClientOriginalExtension();
            $path = $file->storeAs('poster', $fileName, "public");
        }

        $updateData = $movie->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $request->hasFile('poster') ? $path : $movie->poster,
            'description' => $request->description,
            'actived' => 1
        ]);

        if($updateData){
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil menambahkan data!');
        }else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');

        }
    }

    /**
     * Remove the specified resource from storage.
    */
    public function destroy(Movie $movie, $id)
    {

        //count() : menghitung jumlah data yang didapat
        $schedules = Schedule::where('movie_id', $id)->count();
        if($schedules) {
            return redirect()->route('admin.movies.index')->with('error', 'Tidak dapat menghapus data film! Data tertaut dengan jadwal tayang');
        }


        $movie = Movie::find($id);

        $deleteData = $movie->delete();
        if($deleteData){
            return redirect()->route('admin.movies.index')->with('success', 'Berhasil menghapus data film!');
        }else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }

        // Movie::where('id', $id)->delete();
        // return redirect()->route('admin.movies.index')->with('success', 'Berhasil menghapus data film!');
    }

    public function nonactive($id)
    {
        $movie = Movie::findOrFail($id);
        $nonActiveData = $movie->update(['actived' => 0]);

        if($nonActiveData){
            return redirect()->back()->with('success', 'Film berhasil dinonaktifkan.');
        }else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    public function trash()
    {
        $movieTrash = Movie::onlyTrashed()->get();
        return view('admin.movie.trash', compact('movieTrash'));
    }

    public function restore($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        // restore()
        $movie->restore();
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $movie = Movie::onlyTrashed()->find($id);
        //mencari file poster di storage
        $filePath = storage_path('app/public/' . $movie->poster);
        if (file_exists($filePath)) {
            //unlink : delete/buang
            unlink ($filePath);
        }
        // forceDelete() -> menghapus data secara permanent
        $movie->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus permanent!');
    }

    public function export()
    {
        //
        //
        $fileName = "data-film.xlsx";
        //
        return Excel::download(new MovieExport, $fileName);
    }
}
