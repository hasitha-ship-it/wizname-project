<?php

namespace App\Http\Controllers;

use App\Models\HostingPlan;
use Illuminate\Http\Request;

class AdminHostingController extends Controller
{
    public function index()
    {
        return view('admin.hosting-plans');
    }

    public function getPlans($type)
    {
        $plans = HostingPlan::where('type', $type)
            ->active()
            ->ordered()
            ->get();
        
        return response()->json($plans);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'type' => 'required|in:shared,dedicated',
                'name' => 'required|string|max:255',
                'monthly_price' => 'required|numeric|min:0',
                'yearly_price' => 'nullable|numeric|min:0',
                'ssd_storage' => 'nullable|string',
                'bandwidth' => 'nullable|string',
                'websites' => 'nullable|string',
                'free_ssl' => 'nullable|boolean',
                'daily_backup' => 'nullable|boolean',
                'priority_support' => 'nullable|boolean',
                'ram' => 'nullable|string',
                'storage' => 'nullable|string',
            ]);

            // Set default values for boolean fields if not present
            $validated['free_ssl'] = $validated['free_ssl'] ?? false;
            $validated['daily_backup'] = $validated['daily_backup'] ?? false;
            $validated['priority_support'] = $validated['priority_support'] ?? false;

            $plan = HostingPlan::create($validated);

            return response()->json([
                'success' => true,
                'plan' => $plan
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Hosting plan creation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create plan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $plan = HostingPlan::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'monthly_price' => 'required|numeric|min:0',
            'yearly_price' => 'nullable|numeric|min:0',
            'ssd_storage' => 'nullable|string',
            'bandwidth' => 'nullable|string',
            'websites' => 'nullable|string',
            'free_ssl' => 'nullable|boolean',
            'daily_backup' => 'nullable|boolean',
            'priority_support' => 'nullable|boolean',
            'ram' => 'nullable|string',
            'storage' => 'nullable|string',
        ]);

        // Set default values for boolean fields if not present
        $validated['free_ssl'] = $validated['free_ssl'] ?? false;
        $validated['daily_backup'] = $validated['daily_backup'] ?? false;
        $validated['priority_support'] = $validated['priority_support'] ?? false;

        $plan->update($validated);

        return response()->json([
            'success' => true,
            'plan' => $plan
        ]);
    }

    public function destroy($id)
    {
        $plan = HostingPlan::findOrFail($id);
        $plan->delete();

        return response()->json([
            'success' => true
        ]);
    }

    public function updateOrder(Request $request)
    {
        $orders = $request->input('orders', []);

        foreach ($orders as $order) {
            HostingPlan::where('id', $order['id'])
                ->update(['sort_order' => $order['sort_order']]);
        }

        return response()->json([
            'success' => true
        ]);
    }
}
