<?php
namespace App\Http\Controllers\OMC;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    public function index()
    {
        $query = Partner::query();
        if (\Illuminate\Support\Facades\Schema::hasColumn('partners', 'is_pinned')) {
            $query->orderByDesc('is_pinned');
        }
        $partners = $query->orderBy('order', 'asc')->orderBy('id', 'asc')->paginate(24);
        return view('omc.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('omc.partners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|max:1024',
            'type' => 'required|string|max:50',
            'tier' => 'nullable|in:standard,strategic,major_donor',
            'order' => 'nullable|integer',
        ]);

        $data = $request->except(['logo', 'description_id', 'description_en']);
        $data['logo'] = '';
        $data['is_pinned'] = $request->boolean('is_pinned');
        $data['tier'] = $request->input('tier', 'standard');

        // Mapping Multibahasa JSON
        $data['description'] = [
            'id' => $request->description_id ?? '-',
            'en' => $request->description_en ?? '-'
        ];

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('partners', 'public');
        }

        Partner::create($data);
        return redirect()->route('omc.partners.index')->with('success', 'Mitra Strategis Berhasil Ditambahkan!');
    }

    public function edit(Partner $partner)
    {
        return view('omc.partners.edit', compact('partner'));
    }

    public function update(Request $request, Partner $partner)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|max:1024',
            'type' => 'required|string|max:50',
            'tier' => 'nullable|in:standard,strategic,major_donor',
        ]);

        $data = $request->except(['logo', 'description_id', 'description_en']);
        $data['is_pinned'] = $request->boolean('is_pinned');
        $data['tier'] = $request->input('tier', 'standard');

        // Mapping Multibahasa JSON
        $data['description'] = [
            'id' => $request->description_id,
            'en' => $request->description_en
        ];

        if ($request->hasFile('logo')) {
            // Hapus Logo Lama
            if ($partner->logo && ! str_starts_with($partner->logo, 'http')) {
                Storage::disk('public')->delete($partner->logo);
            }
            $data['logo'] = $request->file('logo')->store('partners', 'public');
        }

        $partner->update($data);
        return redirect()->route('omc.partners.index')->with('success', 'Data Mitra Telah Diperbarui!');
    }

    public function togglePin(Partner $partner)
    {
        $partner->update(['is_pinned' => ! $partner->is_pinned]);
        $msg = $partner->is_pinned ? "{$partner->name} disematkan di posisi teratas." : "Pin untuk {$partner->name} dilepas.";
        return redirect()->back()->with('success', $msg);
    }

    public function destroy(Partner $partner)
    {
        if ($partner->logo) {
            Storage::disk('public')->delete($partner->logo);
        }
        $partner->delete();
        return redirect()->route('omc.partners.index')->with('success', 'Mitra Telah Dihapus dari Sistem.');
    }
}
