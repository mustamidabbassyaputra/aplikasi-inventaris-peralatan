<?php
namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Category;
use App\Http\Requests\StoreEquipmentRequest;
use App\Http\Requests\UpdateEquipmentRequest;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipment::with('category');

        // Pencarian nama, kode, atau merek
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        $query->when($request->filled('category_id'), function ($q) use ($request) {
            $q->where('category_id', $request->category_id);
        });

        // Filter kondisi
        $query->when($request->filled('condition'), function ($q) use ($request) {
            $q->where('condition', $request->condition);
        });

        $equipments = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('equipments.index', compact('equipments', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('equipments.create', compact('categories'));
    }

    public function store(StoreEquipmentRequest $request)
    {
        Equipment::create($request->validated());

        return redirect()->route('equipments.index')
            ->with('success', 'Data peralatan berhasil ditambahkan.');
    }

    public function show(Equipment $equipment)
    {
        $equipment->load('category');

        return view('equipments.show', compact('equipment'));
    }

    public function edit(Equipment $equipment)
    {
        $categories = Category::orderBy('name')->get();

        return view('equipments.edit', compact('equipment', 'categories'));
    }

    public function update(
        UpdateEquipmentRequest $request,
        Equipment $equipment
    ) {
        $equipment->update($request->validated());

        return redirect()->route('equipments.index')
            ->with('success', 'Data peralatan berhasil diperbarui.');
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();

        return redirect()->route('equipments.index')
            ->with('success', 'Data peralatan berhasil dihapus.');
    }
}
