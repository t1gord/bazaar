<?php

namespace App\Console\Commands;

use App\Models\City;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * Импорт городов из JSON файла в БД
 */
class ImportCities extends Command
{
    protected $signature = 'import:cities';
    protected $description = 'Import cities from JSON file to the database';

    /**
     * @return void
     */
    public function handle(): void
    {
        $filePath = public_path('cities.json');

        $data = json_decode(file_get_contents($filePath), true);

        foreach ($data as $item) {
            City::create([
                'name' => $item['name'],
                'slug' => Str::slug($item['name']),
                'address' => $item['contact_address'],

            ]);
        }

        $this->info('Cities imported successfully!');
    }


}
