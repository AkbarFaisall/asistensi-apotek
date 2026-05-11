<?php
namespace App\Http\Controllers;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller {
    public function index() {
        return response()->json(Medicine::with('supplier')->get());
    }
    public function store(Request $request) {
        $obat = Medicine::create($request->all());
        return response()->json($obat, 201);
    }
    public function show($id) {
        $obat = Medicine::with('supplier')->findOrFail($id);
        return response()->json($obat);
    }
    public function update(Request $request, $id) {
        $obat = Medicine::findOrFail($id);
        $obat->update($request->all());
        return response()->json($obat);
    }
    public function destroy($id) {
        Medicine::destroy($id);
        return response()->json(null, 204);
    }
}