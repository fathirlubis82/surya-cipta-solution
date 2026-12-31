<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use App\Models\WorkshopSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCatalogController extends Controller
{
    public function index()
    {
        $categories = ServiceCategory::withCount('bookings')->orderBy('sort_order')->get();
        $warrantyDuration = WorkshopSetting::getValue('warranty_policy_duration', 'Hingga 1 Tahun (Kebijakan Resmi)');
        $warrantyNotes = WorkshopSetting::getValue('warranty_policy_notes', '');

        return view('admin.catalog.index', compact('categories', 'warrantyDuration', 'warrantyNotes'));
    }

    public function updateCategory(Request $request, ServiceCategory $category)
    {
        $validated = $request->validate([
            'min_price' => ['required', 'integer', 'min:0'],
            'max_price' => ['required', 'integer', 'gte:min_price'],
            'warranty_label' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category->update([
            'min_price' => $validated['min_price'],
            'max_price' => $validated['max_price'],
            'warranty_label' => $validated['warranty_label'] ?? $category->warranty_label,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $category->is_active,
        ]);

        return redirect()->route('admin.catalog.index')->with('success', "Tarif layanan {$category->name} berhasil diperbarui.");
    }

    public function updateWarranty(Request $request)
    {
        $validated = $request->validate([
            'warranty_policy_duration' => ['required', 'string', 'max:150'],
            'warranty_policy_notes' => ['required', 'string', 'max:1000'],
        ]);

        WorkshopSetting::setValue('warranty_policy_duration', $validated['warranty_policy_duration']);
        WorkshopSetting::setValue('warranty_policy_notes', $validated['warranty_policy_notes']);

        return redirect()->route('admin.catalog.index')->with('success', 'Kebijakan garansi resmi berhasil diperbarui dan tersinkron ke halaman Garansi.');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'icon_name' => ['required', 'string', 'max:60'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'symptoms_text' => ['nullable', 'string', 'max:1000'],
            'min_price' => ['required', 'integer', 'min:0'],
            'max_price' => ['required', 'integer', 'gte:min_price'],
            'warranty_label' => ['nullable', 'string', 'max:100'],
        ], [
            'name.required' => 'Nama layanan wajib diisi.',
            'max_price.gte' => 'Tarif maksimal harus lebih besar atau sama dengan tarif minimal.',
        ]);

        $base = Str::slug($validated['name']) ?: 'layanan';
        $slug = $base;
        $i = 2;
        while (ServiceCategory::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        $symptoms = collect(preg_split('/\r\n|\r|\n/', (string) ($validated['symptoms_text'] ?? '')))
            ->map(fn ($s) => trim($s))
            ->filter()
            ->values()
            ->all();

        ServiceCategory::create([
            'slug' => $slug,
            'name' => $validated['name'],
            'icon_name' => $validated['icon_name'],
            'short_description' => $validated['short_description'] ?? '',
            'symptoms' => $symptoms,
            'min_price' => $validated['min_price'],
            'max_price' => $validated['max_price'],
            'warranty_max_months' => 12,
            'warranty_label' => $validated['warranty_label'] ?: 'Garansi s/d 1 Tahun',
            'is_active' => true,
            'sort_order' => (ServiceCategory::max('sort_order') ?? 0) + 1,
        ]);

        return redirect()->route('admin.catalog.index')->with('success', "Layanan {$validated['name']} berhasil ditambahkan ke katalog.");
    }

    public function destroyCategory(ServiceCategory $category)
    {
        if ($category->bookings()->exists()) {
            $category->update(['is_active' => false]);

            return redirect()->route('admin.catalog.index')
                ->with('success', "Layanan {$category->name} dinonaktifkan karena sudah memiliki riwayat booking. Data lama tetap aman.");
        }

        $name = $category->name;
        $category->delete();

        return redirect()->route('admin.catalog.index')->with('success', "Layanan {$name} berhasil dihapus dari katalog.");
    }
}
