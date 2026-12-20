<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\State;
use App\Models\Lga;

class NigeriaLocationSeeder extends Seeder
{
    public function run()
    {
        $data = json_decode(file_get_contents(database_path('data/nigeria.json')), true);

        foreach ($data as $item) {
            $state = State::create([
                'name' => $item['state']
            ]);

            foreach ($item['lgas'] as $lga) {
                Lga::create([
                    'state_id' => $state->id,
                    'name' => $lga
                ]);
            }
        }
    }
}