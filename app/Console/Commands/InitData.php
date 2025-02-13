<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
class InitData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:init-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // $categoryData = [];
        // for ($i = 1; $i < 10; $i++) {
        //     array_push($categoryData, [
        //         'name' => 'category-' . $i,
        //         'sort' => $i,
        //         'description' => 'description for category ' . $i
        //     ]);
        // }
        // DB::table('categories')->insert($categoryData);

        $productData = []; 
        for ($i = 1; $i <= 1000; $i++) {
            array_push($productData, [
                'name' => 'Product name-' . $i,
                'info' => md5($i),
                'description' => md5($i) . " " . md5("as"),
                'qty' => $i,
                'sort' => $i,
                'category_id' => rand(1, 9),
                'price' => rand(1000000, 100000000),
                'sale_off' => rand(1, 99),
                'social_link' => "Link toi MXH"
            ]);
        }
        DB::table('products')->insert($productData);
        // =>>> khong nen viet lenh query vao trong vong lap
    }
}
