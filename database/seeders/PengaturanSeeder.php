<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pengaturans')->insert([
            ['key' => 'app_name', 'value' => 'Ran Cukurin', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'contact_whatsapp', 'value' => '081234567890', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'address', 'value' => 'Jl. Baru Perjuangan No.89M, RT.002/RW.008, Marga Mulya, Kec. Bekasi Utara, Kota Bekasi, Jawa Barat 17143', 'created_at' => now(), 'updated_at' => now()]
        ]);
    }
}
