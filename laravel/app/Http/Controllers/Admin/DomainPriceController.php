<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DomainPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DomainPriceController extends Controller
{
    /**
     * Display domain prices with search
     */
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        
        $prices = DomainPrice::query()
            ->when($search, function($query) use ($search) {
                $query->where('tld', 'like', "%{$search}%");
            })
            ->orderByRaw("
                CASE category 
                    WHEN 'popular' THEN 1
                    WHEN 'premium' THEN 2
                    WHEN 'new_gtld' THEN 3
                    WHEN 'country' THEN 4
                    ELSE 5
                END
            ")
            ->orderBy('tld', 'asc')
            ->paginate(100);
        
        return view('admin.domain-prices.index', compact('prices', 'search'));
    }

    /**
     * Update single TLD price
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'registration_price' => 'required|numeric|min:0',
            'renewal_price' => 'required|numeric|min:0',
            'icann_fee' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $price = DomainPrice::findOrFail($id);
        $price->update($request->only(['registration_price', 'renewal_price', 'icann_fee']));

        return response()->json([
            'success' => true,
            'message' => 'Price updated successfully!'
        ]);
    }

    /**
     * Upload and import CSV
     */
    public function uploadCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:10240'
        ]);

        $file = $request->file('csv_file');
        $path = $file->getRealPath();
        $csvData = array_map('str_getcsv', file($path));
        
        // Remove header row
        $headers = array_shift($csvData);
        
        $imported = 0;
        $errors = [];

        foreach ($csvData as $index => $row) {
            if (count($row) < 5) {
                $errors[] = "Row " . ($index + 2) . ": Incomplete data";
                continue;
            }

            try {
                DomainPrice::updateOrCreate(
                    ['tld' => trim($row[0])],
                    [
                        'registration_price' => floatval($row[1]),
                        'renewal_price' => floatval($row[2]),
                        'icann_fee' => floatval($row[3]),
                        'category' => $row[4] ?? 'general',
                        'sort_order' => isset($row[5]) ? intval($row[5]) : 999,
                    ]
                );
                $imported++;
            } catch (\Exception $e) {
                $errors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
            }
        }

        return back()->with('success', "Imported {$imported} TLDs successfully!" . 
            (count($errors) > 0 ? " " . count($errors) . " errors occurred." : ""));
    }

    /**
     * Download CSV template
     */
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="tld_price_template.csv"',
        ];

        $template = "tld,registration_price,renewal_price,icann_fee,category,sort_order\n";
        $template .= "com,12.99,14.99,0.18,popular,1\n";
        $template .= "org,13.99,15.99,0.18,popular,2\n";
        $template .= "net,14.99,16.99,0.18,popular,3\n";

        return response()->make($template, 200, $headers);
    }

    /**
     * Export current prices
     */
    public function export()
    {
        $prices = DomainPrice::ordered()->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="domain_prices_export.csv"',
        ];

        $callback = function() use ($prices) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['tld', 'registration_price', 'renewal_price', 'icann_fee', 'category', 'sort_order']);

            foreach ($prices as $price) {
                fputcsv($file, [
                    $price->tld,
                    $price->registration_price,
                    $price->renewal_price,
                    $price->icann_fee,
                    $price->category,
                    $price->sort_order,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
