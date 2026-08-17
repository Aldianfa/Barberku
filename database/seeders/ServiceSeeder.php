<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [

            /*
            |--------------------------------------------------------------------------
            | Haircut
            |--------------------------------------------------------------------------
            */

            [
                'category_id' => 1,
                'name' => 'Potong Rambut Reguler',
                'description' => 'Haircut reguler.',
                'duration' => 45,
                'price' => 60000,
            ],
            [
                'category_id' => 1,
                'name' => 'Potong Rambut Senior',
                'description' => 'Haircut oleh senior barber.',
                'duration' => 60,
                'price' => 70000,
            ],

            /*
            |--------------------------------------------------------------------------
            | Chemical
            |--------------------------------------------------------------------------
            */

            [
                'category_id' => 2,
                'name' => 'Hair Toning',
                'description' => 'Pewarnaan rambut untuk hasil warna hitam atau coklat tua yang natural.',
                'duration' => 90,
                'price' => 100000,
            ],
            [
                'category_id' => 2,
                'name' => 'Perming',
                'description' => 'Perawatan rambut untuk hasil tekstur rambut bergelombang atau keriting.',
                'duration' => 180,
                'price' => 350000,
            ],

            /*
            |--------------------------------------------------------------------------
            | Refreshment
            |--------------------------------------------------------------------------
            */

            [
                'category_id' => 3,
                'name' => 'Eye Mask',
                'description' => 'Masker mata untuk membantu mengurangi kantung mata hitam.',
                'duration' => 10,
                'price' => 10000,
            ],
            [
                'category_id' => 3,
                'name' => 'Peel Off Mask (Nose)',
                'description' => 'Masker hidung untuk mengangkat komedo dan sel kulit mati.',
                'duration' => 15,
                'price' => 15000,
            ],
            [
                'category_id' => 3,
                'name' => 'Peel Off Mask (Full Face)',
                'description' => 'Masker wajah untuk membersihkan komedo dan sel kulit mati di seluruh wajah.',
                'duration' => 20,
                'price' => 45000,
            ],
            [
                'category_id' => 3,
                'name' => 'Face Refreshment',
                'description' => 'Pijat totok wajah untuk melancarkan peredaran darah.',
                'duration' => 30,
                'price' => 45000,
            ],
            [
                'category_id' => 3,
                'name' => 'Hair Refreshment',
                'description' => 'Relaksasi di area kepala untuk menghaluskan rambut.',
                'duration' => 30,
                'price' => 45000,
            ],
            [
                'category_id' => 3,
                'name' => 'Ear Candle',
                'description' => 'Terapi untuk membersihkan kotoran di telinga.',
                'duration' => 30,
                'price' => 30000,
            ],
            [
                'category_id' => 3,
                'name' => 'Shaving',
                'description' => 'Cukur jenggot dan kumis untuk tampilan wajah lebih rapi.',
                'duration' => 30,
                'price' => 40000,
            ],
            [
                'category_id' => 3,
                'name' => 'Pijat Pundak & Kepala',
                'description' => 'Relaksasi untuk area pundak dan kepala.',
                'duration' => 30,
                'price' => 30000,
            ],

            /*
            |--------------------------------------------------------------------------
            | Bundling
            |--------------------------------------------------------------------------
            */

            [
                'category_id' => 4,
                'name' => 'Paket Peel Off Mask Full (Regular)',
                'description' => 'Haircut Regular + Peel Off Mask Full Face.',
                'duration' => 65,
                'price' => 94500,
            ],
            [
                'category_id' => 4,
                'name' => 'Paket Peel Off Mask Full (Senior)',
                'description' => 'Haircut Senior + Peel Off Mask Full Face.',
                'duration' => 80,
                'price' => 103500,
            ],

            [
                'category_id' => 4,
                'name' => 'Paket Ear Candle (Regular)',
                'description' => 'Haircut Regular + Ear Candle.',
                'duration' => 75,
                'price' => 81000,
            ],
            [
                'category_id' => 4,
                'name' => 'Paket Ear Candle (Senior)',
                'description' => 'Haircut Senior + Ear Candle.',
                'duration' => 90,
                'price' => 90000,
            ],

            [
                'category_id' => 4,
                'name' => 'Paket Face Refreshment (Regular)',
                'description' => 'Haircut Regular + Face Refreshment.',
                'duration' => 75,
                'price' => 94500,
            ],
            [
                'category_id' => 4,
                'name' => 'Paket Face Refreshment (Senior)',
                'description' => 'Haircut Senior + Face Refreshment.',
                'duration' => 90,
                'price' => 103500,
            ],

            [
                'category_id' => 4,
                'name' => 'Paket Hair Refreshment (Regular)',
                'description' => 'Haircut Regular + Hair Refreshment.',
                'duration' => 75,
                'price' => 94500,
            ],
            [
                'category_id' => 4,
                'name' => 'Paket Hair Refreshment (Senior)',
                'description' => 'Haircut Senior + Hair Refreshment.',
                'duration' => 90,
                'price' => 103500,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
