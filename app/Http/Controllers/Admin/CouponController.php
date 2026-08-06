<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()->paginate(15)->withQueryString();
        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required','string','max:30','unique:coupons,code'],
            'type' => ['required','in:percent,fixed'],
            'value' => ['required','numeric','min:0'],
            'min_subtotal' => ['nullable','numeric','min:0'],
            'starts_at' => ['nullable','date'],
            'expires_at' => ['nullable','date','after_or_equal:starts_at'],
            'usage_limit' => ['nullable','integer','min:1'],
            'is_active' => ['nullable','boolean'],
        ]);

        $data['code'] = strtoupper(trim($data['code']));
        $data['min_subtotal'] = $data['min_subtotal'] ?? 0;

        // ✅ checkbox-friendly default: active unless explicitly unchecked
        $data['is_active'] = $request->boolean('is_active', true);

        $coupon = Coupon::create($data);

        // ✅ Audit log
        AuditLogger::log(
            action: 'coupon.created',
            entityType: 'Coupon',
            entityId: $coupon->id,
            meta: [
                'code' => $coupon->code,
                'type' => $coupon->type,
                'value' => $coupon->value,
                'min_subtotal' => $coupon->min_subtotal,
                'starts_at' => $coupon->starts_at,
                'expires_at' => $coupon->expires_at,
                'usage_limit' => $coupon->usage_limit,
                'is_active' => $coupon->is_active,
                'by' => auth()->user()?->email,
            ]
        );

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon created.');
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $old = $coupon->toArray(); // ✅ capture before update

        $data = $request->validate([
            'code' => ['required','string','max:30','unique:coupons,code,'.$coupon->id],
            'type' => ['required','in:percent,fixed'],
            'value' => ['required','numeric','min:0'],
            'min_subtotal' => ['nullable','numeric','min:0'],
            'starts_at' => ['nullable','date'],
            'expires_at' => ['nullable','date','after_or_equal:starts_at'],
            'usage_limit' => ['nullable','integer','min:1'],
            'is_active' => ['nullable','boolean'],
        ]);

        $data['code'] = strtoupper(trim($data['code']));
        $data['min_subtotal'] = $data['min_subtotal'] ?? 0;

        // ✅ checkbox-friendly: if unchecked, set false; if checked, set true
        $data['is_active'] = $request->boolean('is_active', false);

        $coupon->update($data);

        // ✅ Audit log
        AuditLogger::log(
            action: 'coupon.updated',
            entityType: 'Coupon',
            entityId: $coupon->id,
            meta: [
                'old' => [
                    'code' => $old['code'] ?? null,
                    'type' => $old['type'] ?? null,
                    'value' => $old['value'] ?? null,
                    'min_subtotal' => $old['min_subtotal'] ?? null,
                    'starts_at' => $old['starts_at'] ?? null,
                    'expires_at' => $old['expires_at'] ?? null,
                    'usage_limit' => $old['usage_limit'] ?? null,
                    'is_active' => $old['is_active'] ?? null,
                ],
                'new' => [
                    'code' => $coupon->code,
                    'type' => $coupon->type,
                    'value' => $coupon->value,
                    'min_subtotal' => $coupon->min_subtotal,
                    'starts_at' => $coupon->starts_at,
                    'expires_at' => $coupon->expires_at,
                    'usage_limit' => $coupon->usage_limit,
                    'is_active' => $coupon->is_active,
                ],
                'by' => auth()->user()?->email,
            ]
        );

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon updated.');
    }

    public function destroy(Coupon $coupon)
    {
        $snapshot = $coupon->toArray();

        $coupon->delete();

        // ✅ Audit log
        AuditLogger::log(
            action: 'coupon.deleted',
            entityType: 'Coupon',
            entityId: $snapshot['id'] ?? null,
            meta: [
                'deleted' => [
                    'code' => $snapshot['code'] ?? null,
                    'type' => $snapshot['type'] ?? null,
                    'value' => $snapshot['value'] ?? null,
                    'min_subtotal' => $snapshot['min_subtotal'] ?? null,
                    'starts_at' => $snapshot['starts_at'] ?? null,
                    'expires_at' => $snapshot['expires_at'] ?? null,
                    'usage_limit' => $snapshot['usage_limit'] ?? null,
                    'is_active' => $snapshot['is_active'] ?? null,
                ],
                'by' => auth()->user()?->email,
            ]
        );

        return back()->with('success', 'Coupon deleted.');
    }
}