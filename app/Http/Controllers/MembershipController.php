<?php

namespace App\Http\Controllers;

use App\Exports\MembershipExport;
use App\Models\Membership;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class MembershipController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $memberships = Membership::with('users')->get();
        return view('admin.membership.index', compact('memberships'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.membership.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'package_name' => 'required|in:Silver,Gold',
            'price' => 'required|numeric',
            'duration' => 'required|integer'
        ], [
            'package_name.required' => 'Jenis Paket harus dipilih',
            'price.required' => 'Harga harus diisi',
            'duration.required' => 'Durasi harus diisi'
        ]);

        $createData = Membership::create([
            'package_name' => $request->package_name,
            'price' => $request->price,
            'duration' => $request->duration,
        ]);

        if ($createData) {
            return redirect()->route('admin.memberships.index')->with('success', 'Berhasil tambah data membership!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silakan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Membership $membership)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Membership $membership, $id)
    {
        $membership = Membership::find($id);
        return view('admin.membership.edit', compact('membership'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'duration' => 'required|integer'
        ], [
            'price.required' => 'Harga harus diisi',
            'duration.required' => 'Durasi harus diisi'
        ]);

        $updateData = Membership::where('id', $id)->update([
            'price' => $request->price,
            'duration' => $request->duration,
        ]);

        if ($updateData) {
            return redirect()->route('admin.memberships.index')->with('success', 'Berhasil update data membership!');
        } else {
            return redirect()->back()->with('error', 'Gagal! silakan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Membership::where('id', $id)->delete();
        return redirect()->route('admin.memberships.index')->with('success', 'Berhasil Menghapus Data Membership');
    }

    public function trash()
    {
        $membershipTrash = Membership::onlyTrashed()->get();
        return view('admin.membership.trash', compact('membershipTrash'));
    }

    public function restore($id)
    {
        $membership = Membership::onlyTrashed()->find($id);
        $membership->restore();
        return redirect()->route('admin.memberships.index')->with('success', 'Berhasil mengembalikan data');
    }

    public function deletePermanent($id)
    {
        $deletePermanent = Membership::onlyTrashed()->find($id);
        $deletePermanent->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus seutuhnya');
    }

    public function exportExcel()
    {
        $fileName = 'data-membership.xlsx';
        return Excel::download(new MembershipExport, $fileName);
    }
}
