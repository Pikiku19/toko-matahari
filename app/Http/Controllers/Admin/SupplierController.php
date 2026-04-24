<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::latest()->paginate(10);
        return view('admin.supplier.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.supplier.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'alamat'        => 'required|string',
            'no_telp'       => 'required|string|max:20',
        ], [
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'alamat.required'        => 'Alamat wajib diisi.',
            'no_telp.required'       => 'Nomor telepon wajib diisi.',
        ]);

        Supplier::create($request->all());

        return redirect()->route('admin.supplier.index')
                         ->with('success', 'Supplier berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('admin.supplier.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'alamat'        => 'required|string',
            'no_telp'       => 'required|string|max:20',
        ]);

        $supplier = Supplier::findOrFail($id);
        $supplier->update($request->all());

        return redirect()->route('admin.supplier.index')
                         ->with('success', 'Supplier berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        return redirect()->route('admin.supplier.index')
                         ->with('success', 'Supplier berhasil dihapus!');
    }
}