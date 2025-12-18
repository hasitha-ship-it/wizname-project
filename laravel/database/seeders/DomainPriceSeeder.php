<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DomainPriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Load TLD list from external file
        $tldList = include __DIR__ . '/tld_list.php';
        
        $domains = [];
        foreach ($tldList as $tld => $data) {
            $domains[] = [
                'tld' => $tld,
                'registration_price' => $data[0],
                'renewal_price' => $data[1],
                'icann_fee' => $data[2],
                'category' => $data[3],
                'sort_order' => $data[4],
            ];
        }

        foreach ($domains as $domain) {
            \App\Models\DomainPrice::updateOrCreate(
                ['tld' => $domain['tld']],
                $domain
            );
        }
        
        echo "Seeded " . count($domains) . " TLDs successfully!\n";
    }
}
