<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class SekolahController extends Controller
{
    /**
     * Menampilkan daftar sekolah.
     * Dinas dapat melihat semua sekolah.
     * Operator hanya dapat melihat sekolah miliknya.
     */
    public function index(Request $request)
    {
        $query = Sekolah::query();

        if ($request->user()->isSekolah()) {
            $query->where('id', $request->user()->sekolah_id);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->whereLike('nama', "%{$cari}%")
                    ->orWhereLike('npsn', "%{$cari}%")
                    ->orWhereLike('kecamatan', "%{$cari}%");
            });
        }

        $sekolahs = $query->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('sekolah.index', compact('sekolahs'));
    }

    /**
     * Menampilkan formulir tambah sekolah.
     */
    public function create()
    {
        return view('sekolah.create');
    }

    /**
     * Menyimpan data sekolah baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Sekolah::create($data);

        return redirect()
            ->route('dinas.sekolah.index')
            ->with('success', 'Data sekolah berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit sekolah.
     */
    public function edit(Sekolah $sekolah)
    {
        Gate::authorize('update', $sekolah);

        return view('sekolah.edit', compact('sekolah'));
    }

    /**
     * Memperbarui data sekolah.
     */
    public function update(Request $request, Sekolah $sekolah)
    {
        Gate::authorize('update', $sekolah);

        $rules = $this->rules($sekolah->id);

        // Operator sekolah tidak diperbolehkan mengubah NPSN.
        if ($request->user()->isSekolah()) {
            unset($rules['npsn']);
        }

        $data = $request->validate($rules);

        $sekolah->update($data);

        return $this->kembali($request)
            ->with('success', 'Data sekolah berhasil diperbarui.');
    }

    /**
     * Menghapus data sekolah.
     */
    public function destroy(Sekolah $sekolah)
    {
        $sekolah->delete();

        return redirect()
            ->route('dinas.sekolah.index')
            ->with('success', 'Data sekolah berhasil dihapus.');
    }

    /**
     * Mengarahkan pengguna kembali sesuai perannya.
     */
    private function kembali(Request $request)
    {
        if ($request->user()->isDinas()) {
            return redirect()->route('dinas.sekolah.index');
        }

        return redirect()->route('dashboard');
    }

    /**
     * Aturan validasi data sekolah.
     */
    private function rules(?int $id = null): array
    {
        return [
            'npsn' => [
                'required',
                'string',
                'size:8',
                Rule::unique('sekolahs', 'npsn')->ignore($id),
            ],

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'jenjang' => [
                'required',
                Rule::in(['SD', 'SMP', 'SMA', 'SMK']),
            ],

            'status' => [
                'required',
                Rule::in(['Negeri', 'Swasta']),
            ],

            'alamat' => [
                'required',
                'string',
            ],

            'kecamatan' => [
                'required',
                'string',
                'max:100',
            ],

            'telepon' => [
                'nullable',
                'string',
                'max:20',
            ],

            'latitude' => [
                'required',
                'numeric',
                'between:-90,90',
            ],

            'longitude' => [
                'required',
                'numeric',
                'between:-180,180',
            ],
        ];
    }

    /**
     * Menampilkan dashboard Admin.
     */
    public function dashboard()
    {
        $totalSekolah = Sekolah::count();

        $totalNegeri = Sekolah::where('status', 'Negeri')->count();

        $totalSwasta = Sekolah::where('status', 'Swasta')->count();

        $totalSD = Sekolah::where('jenjang', 'SD')->count();

        $totalSMP = Sekolah::where('jenjang', 'SMP')->count();

        $totalSMA = Sekolah::where('jenjang', 'SMA')->count();

        $totalSMK = Sekolah::where('jenjang', 'SMK')->count();

        return view('admin.dashboard', compact(
            'totalSekolah',
            'totalNegeri',
            'totalSwasta',
            'totalSD',
            'totalSMP',
            'totalSMA',
            'totalSMK'
        ));
    }
}
