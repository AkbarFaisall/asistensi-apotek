<?php
namespace App\Http\Controllers;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller {
    public function index() {
        return response()->json(Supplier::all());
    }
    public function store(Request $request) {
        $pemasok = Supplier::create($request->all());
        return response()->json($pemasok, 201);
    }
    public function show($id) {
        $pemasok = Supplier::findOrFail($id);
        return response()->json($pemasok);
    }
    public function update(Request $request, $id) {
        $pemasok = Supplier::findOrFail($id);
        $pemasok->update($request->all());
        return response()->json($pemasok);
    }
    public function destroy($id) {
        Supplier::destroy($id);
        return response()->json(null, 204);
    }
}