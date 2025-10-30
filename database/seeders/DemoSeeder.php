<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Facility;
use App\Models\Task;
use App\Models\Payment;

class DemoSeeder extends Seeder
{
    public function run()
    {
        // 作業所を作成して変数に格納
        $facilityA = Facility::create(['name' => 'A型作業所']);
        $facilityB = Facility::create(['name' => 'B型作業所']);

        // タスク
        Task::create([
            'facility_id' => $facilityA->id,
            'title' => 'ヤーコン洗浄',
            'status' => 1
        ]);
        Task::create([
            'facility_id' => $facilityB->id,
            'title' => 'ヤーコンカット',
            'status' => 2
        ]);

        // 支払い
        Payment::create([
            'facility_id' => $facilityA->id,
            'amount' => 5000
        ]);
        Payment::create([
            'facility_id' => $facilityB->id,
            'amount' => 7000
        ]);
    }
}
