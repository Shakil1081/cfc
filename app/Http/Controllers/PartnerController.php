<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    /** Public page: member discounts from partner hospitals, clinics, shops. */
    public function index(Request $request)
    {
        $query = Partner::visible();
        if (array_key_exists($request->input('category'), Partner::CATEGORIES)) {
            $query->where('category', $request->input('category'));
        }

        $partners = $query->orderBy('sort_order')->orderByDesc('discount_percent')->orderBy('name')->get();
        $usedCategories = Partner::visible()->distinct()->pluck('category')->all();

        return view('public.benefits.index', compact('partners', 'usedCategories'));
    }

    // ---------------- Admin ----------------

    public function adminIndex()
    {
        $partners = Partner::orderBy('sort_order')->orderBy('name')->get();
        $editing = request('edit') ? Partner::find(request('edit')) : null;

        return view('admin.partners.index', compact('partners', 'editing'));
    }

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:191',
            'category' => 'required|in:' . implode(',', array_keys(Partner::CATEGORIES)),
            'discount_percent' => 'nullable|numeric|min:0|max:100',
            'discount_text' => 'nullable|string|max:191',
            'details' => 'nullable|string|max:1000',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'website' => 'nullable|url|max:255',
            'valid_until' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required' => 'প্রতিষ্ঠানের নাম লিখুন।',
            'discount_percent.max' => 'ছাড় ১০০%-এর বেশি হতে পারে না।',
        ];
    }

    public function store(Request $request)
    {
        $v = $request->validate($this->rules(), $this->messages());
        $v['is_active'] = $request->has('is_active');
        $v['sort_order'] = $v['sort_order'] ?? 0;
        if ($request->hasFile('logo')) {
            $v['logo_path'] = $request->file('logo')->store('partners', 'public');
        }
        unset($v['logo']);
        Partner::create($v);

        return back()->with('success', "ছাড় প্রদানকারী প্রতিষ্ঠান যোগ হয়েছে: {$v['name']}");
    }

    public function update(Request $request, $id)
    {
        $partner = Partner::findOrFail($id);
        $v = $request->validate($this->rules(), $this->messages());
        $v['is_active'] = $request->has('is_active');
        $v['sort_order'] = $v['sort_order'] ?? 0;
        if ($request->hasFile('logo')) {
            if ($partner->logo_path) {
                Storage::disk('public')->delete($partner->logo_path);
            }
            $v['logo_path'] = $request->file('logo')->store('partners', 'public');
        }
        unset($v['logo']);
        $partner->update($v);

        return redirect()->route('admin.partners.index')->with('success', 'তথ্য আপডেট হয়েছে।');
    }

    public function destroy($id)
    {
        $u = auth()->user();
        abort_unless($u->isAdmin() || $u->isSuperAdmin(), 403);

        $partner = Partner::findOrFail($id);
        if ($partner->logo_path) {
            Storage::disk('public')->delete($partner->logo_path);
        }
        $partner->delete();

        return back()->with('success', 'প্রতিষ্ঠানটি মুছে ফেলা হয়েছে।');
    }
}
