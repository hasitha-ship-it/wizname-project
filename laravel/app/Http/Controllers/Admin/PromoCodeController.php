<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use App\Models\PromoCodeExtension;
use App\Models\DomainPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PromoCodeController extends Controller
{
    public function index()
    {
        $promoCodes = PromoCode::with('extensions')->orderBy('created_at', 'desc')->get();
        return view('admin.promo-codes', compact('promoCodes'));
    }

    public function getExtensions()
    {
        $extensions = DomainPrice::select('extension')
            ->distinct()
            ->orderBy('extension')
            ->get()
            ->pluck('extension');
        
        return response()->json($extensions);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'code' => 'required|string|unique:promo_codes,code|min:3|max:20|alpha_dash',
                'discount_type' => 'required|in:percentage,fixed',
                'discount_value' => 'required|numeric|min:0',
                'expire_date' => 'required|date|after:today',
                'max_uses' => 'nullable|integer|min:1',
                'extensions' => 'required|array|min:1',
                'extensions.*' => 'string'
            ]);

            // Additional validation for discount value
            if ($validated['discount_type'] === 'percentage' && $validated['discount_value'] > 100) {
                return response()->json([
                    'success' => false,
                    'message' => 'Percentage discount cannot exceed 100%'
                ], 422);
            }

            DB::beginTransaction();

            // Create promo code
            $promoCode = PromoCode::create([
                'code' => strtoupper($validated['code']),
                'discount_type' => $validated['discount_type'],
                'discount_value' => $validated['discount_value'],
                'expire_date' => $validated['expire_date'],
                'max_uses' => $validated['max_uses'],
                'created_by' => Auth::id()
            ]);

            // Add extensions
            foreach ($validated['extensions'] as $extension) {
                PromoCodeExtension::create([
                    'promo_code_id' => $promoCode->id,
                    'extension' => $extension
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'promo_code' => $promoCode->load('extensions')
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Promo code creation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create promo code: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $promoCode = PromoCode::findOrFail($id);

            $validated = $request->validate([
                'code' => 'required|string|min:3|max:20|alpha_dash|unique:promo_codes,code,' . $id,
                'discount_type' => 'required|in:percentage,fixed',
                'discount_value' => 'required|numeric|min:0',
                'expire_date' => 'required|date',
                'max_uses' => 'nullable|integer|min:1',
                'is_active' => 'boolean',
                'extensions' => 'required|array|min:1',
                'extensions.*' => 'string'
            ]);

            if ($validated['discount_type'] === 'percentage' && $validated['discount_value'] > 100) {
                return response()->json([
                    'success' => false,
                    'message' => 'Percentage discount cannot exceed 100%'
                ], 422);
            }

            DB::beginTransaction();

            // Update promo code
            $promoCode->update([
                'code' => strtoupper($validated['code']),
                'discount_type' => $validated['discount_type'],
                'discount_value' => $validated['discount_value'],
                'expire_date' => $validated['expire_date'],
                'max_uses' => $validated['max_uses'],
                'is_active' => $validated['is_active'] ?? $promoCode->is_active
            ]);

            // Update extensions
            $promoCode->extensions()->delete();
            foreach ($validated['extensions'] as $extension) {
                PromoCodeExtension::create([
                    'promo_code_id' => $promoCode->id,
                    'extension' => $extension
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'promo_code' => $promoCode->load('extensions')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Promo code update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update promo code: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $promoCode = PromoCode::findOrFail($id);
            $promoCode->delete();

            return response()->json([
                'success' => true
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete promo code'
            ], 500);
        }
    }

    public function toggle($id)
    {
        try {
            $promoCode = PromoCode::findOrFail($id);
            $promoCode->is_active = !$promoCode->is_active;
            $promoCode->save();

            return response()->json([
                'success' => true,
                'is_active' => $promoCode->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to toggle promo code status'
            ], 500);
        }
    }
}
