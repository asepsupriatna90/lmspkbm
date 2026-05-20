<?php

namespace Modules\Academic\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Modules\Academic\Models\Paket;
use Modules\Academic\Http\Requests\PaketRequest;

class PaketController extends Controller
{
    private function buildPageContext(Request $request): array
    {
        $filters = [
            'search' => $request->get('q'),
        ];

        $query = Paket::latest();

        if ($filters['search']) {
            $query->where('nama', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('kode', 'like', '%' . $filters['search'] . '%');
        }

        return [
            'title' => 'Paket',
            'pakets' => $query->withCount('kelas')->paginate(15),
            'filters' => $filters,
        ];
    }

    /**
     * Display a listing of pakets
     */
    public function index(Request $request)
    {
        return view('academic::admin.pakets.page', $this->buildPageContext($request));
    }

    /**
     * Show form for creating new paket
     */
    public function create()
    {
        return view('academic::admin.pakets.page', array_merge(
            $this->buildPageContext(request()),
            ['openModal' => 'create']
        ));
    }

    /**
     * Store a newly created paket
     */
    public function store(PaketRequest $request)
    {
        try {
            Paket::create($request->validated());

            return redirect()->route('admin.academic.paket.index')
                ->with('success', 'Paket berhasil dibuat.');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Gagal membuat paket: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified paket
     */
    public function show(Paket $paket)
    {
        $paket->load('kelas');

        return view('academic::admin.pakets.page', array_merge(
            $this->buildPageContext(request()),
            ['showPaket' => $paket]
        ));
    }

    /**
     * Show form for editing paket
     */
    public function edit(Paket $paket)
    {
        $paket->load('kelas');

        return view('academic::admin.pakets.page', array_merge(
            $this->buildPageContext(request()),
            [
                'openModal' => 'edit',
                'selectedPaket' => $paket,
            ]
        ));
    }

    /**
     * Update the specified paket
     */
    public function update(PaketRequest $request, Paket $paket)
    {
        try {
            $paket->update($request->validated());

            return redirect()->route('admin.academic.paket.index')
                ->with('success', 'Paket berhasil diperbarui.');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Gagal memperbarui paket: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified paket
     */
    public function destroy(Paket $paket)
    {
        try {
            $paket->delete();

            return redirect()->route('admin.academic.paket.index')
                ->with('success', 'Paket berhasil dihapus.');
        } catch (Exception $e) {
            return back()
                ->with('error', 'Gagal menghapus paket: ' . $e->getMessage());
        }
    }
}