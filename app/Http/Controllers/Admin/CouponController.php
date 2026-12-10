<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()->paginate(10);
        return view('admin.coupons.index', compact('coupons'));
    }

        public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        Coupon::create($this->validatedData($request));
        return redirect()->route('admin.coupons.index')->with('success', 'Coupon created.');
    }


    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);
        return view('admin.coupons.create', compact('coupon'));
    }


    public function update(Request $request, Coupon $coupon)
    {
        $coupon->update($this->validatedData($request, $coupon->id));
        return redirect()->route('admin.coupons.index')->with('success', 'Coupon updated.');
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);
        $uniqueRule = $ignoreId
            ? 'required|string|unique:coupons,code,' . $ignoreId . ',id,deleted_at,NULL|max:30'
            : 'required|string|unique:coupons,code,NULL,id,deleted_at,NULL|max:30';

        $data = $request->validate([
            'code'                 => $uniqueRule,
            'description'          => 'nullable|string',
            'type'                 => 'required|in:percentage,fixed',
            'value'                => 'required|numeric|min:0',
            'min_order_amount'     => 'nullable|numeric|min:0',
            'max_discount_amount'  => 'nullable|numeric|min:0',
            'usage_limit'          => 'nullable|integer|min:1',
            'usage_limit_per_user' => 'nullable|integer|min:1',
            'is_active'            => 'nullable|boolean',
            'starts_at'            => 'nullable|date',
            'expires_at'           => $request->filled('starts_at') ? 'nullable|date|after:starts_at' : 'nullable|date',
        ]);

        foreach (['min_order_amount', 'max_discount_amount', 'usage_limit', 'usage_limit_per_user', 'starts_at', 'expires_at'] as $k) {
            if (($data[$k] ?? null) === '') {
                $data[$k] = null;
            }
        }
        $data['min_order_amount'] = $data['min_order_amount'] ?? 0;
        $data['usage_limit_per_user'] = $data['usage_limit_per_user'] ?? 1;
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }



    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return back()->with('success', 'Coupon deleted.');
    }
}
