<?php
namespace Database\Seeders;

use App\Models\{Product, ShiftAssignment, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Password demo: kulaki123 — WAJIB diganti sebelum produksi.
    public function run(): void
    {
        $users = [
            ['Superadmin','admin','superadmin',null,null],['Rina Owner','manager','manager',null,null],
            ['Sari Kasir','kasir1','kasir',null,'pagi'],['Andi Kasir','kasir2','kasir',null,'sore'],
            ['Koki Dapur 1 Pagi','koki1pagi','koki',1,'pagi'],['Koki Dapur 1 Sore','koki1sore','koki',1,'sore'],
            ['Koki Dapur 2 Pagi','koki2pagi','koki',2,'pagi'],['Koki Dapur 2 Sore','koki2sore','koki',2,'sore'],
        ];
        foreach ($users as [$n, $u, $r, $k, $s]) User::create(['name' => $n, 'username' => $u, 'password' => 'kulaki123', 'role' => $r, 'kitchen' => $k, 'shift' => $s, 'is_active' => true]);
        $menu = [
            ['Mie Aceh', 'Mie Aceh Polos banget', 20000, 1],
            ['Mie Aceh', 'Mie Aceh Polos', 26000, 1],
            ['Mie Aceh', 'Mie Aceh Telur', 29000, 1],
            ['Mie Aceh', 'Mie Aceh Ayam', 32000, 1],
            ['Mie Aceh', 'Mie Aceh Ikan Asap', 33000, 1],
            ['Mie Aceh', 'Mie Aceh Daging', 35000, 1],
            ['Mie Aceh', 'Mie Aceh Udang', 35000, 1],
            ['Mie Aceh', 'Mie Aceh Spesial', 45000, 1],
            ['Mie Aceh', 'Mie Aceh Shabu / Sliced Beef', 50000, 1],
            ['Nasi Goreng Aceh', 'Nasi Goreng Polos banget', 20000, 1],
            ['Nasi Goreng Aceh', 'Nasi Goreng Polos', 26000, 1],
            ['Nasi Goreng Aceh', 'Nasi Goreng Telur', 29000, 1],
            ['Nasi Goreng Aceh', 'Nasi Goreng Ayam', 32000, 1],
            ['Nasi Goreng Aceh', 'Nasi Goreng Ikan Asap', 33000, 1],
            ['Nasi Goreng Aceh', 'Nasi Goreng Daging', 35000, 1],
            ['Nasi Goreng Aceh', 'Nasi Goreng Udang', 35000, 1],
            ['Nasi Goreng Aceh', 'Nasi Goreng Spesial', 45000, 1],
            ['Nasi Goreng Aceh', 'Nasi Goreng Shabu / Sliced Beef', 50000, 1],
            ['Mie Bangladesh', 'Mie Bangladesh Single Egg', 18000, 1],
            ['Mie Bangladesh', 'Mie Bangladesh Double Egg', 23000, 1],
            ['Tambahan', 'Acar / Kacang / Emping', 3000, null],
            ['Tambahan', 'Telur Dadar / Mata Sapi', 6000, null],
            ['Minuman', 'Air Mineral (botol sedang) (Panas)', 5000, 2],
            ['Minuman', 'Air Mineral (botol sedang) (Dingin)', 6000, 2],
            ['Minuman', 'Air Putih (gelas) (Panas)', 3000, 2],
            ['Minuman', 'Air Putih (gelas) (Dingin)', 5000, 2],
            ['Minuman', 'Kopi Sanger (Panas)', 18000, 2],
            ['Minuman', 'Kopi Sanger (Dingin)', 20000, 2],
            ['Minuman', 'Kopi Sareng (Panas)', 15000, 2],
            ['Minuman', 'Kopi Sareng (Dingin)', 17000, 2],
            ['Minuman', 'Teh Tarik (Panas)', 18000, 2],
            ['Minuman', 'Teh Tarik (Dingin)', 20000, 2],
            ['Minuman', 'Teh Tarik Cincau (Panas)', 20000, 2],
            ['Minuman', 'Teh Tarik Cincau (Dingin)', 22000, 2],
            ['Minuman', 'Teh Tawar (Panas)', 4000, 2],
            ['Minuman', 'Teh Tawar (Dingin)', 6000, 2],
            ['Minuman', 'Teh Manis (Panas)', 6000, 2],
            ['Minuman', 'Teh Manis (Dingin)', 8000, 2],
            ['Minuman', 'Es Cincau (Dingin)', 14000, 2],
            ['Minuman', 'Es Timun Serut (Dingin)', 16000, 2],
            ['Roti Cane & Kue', 'Roti Cane Polos', 14000, 2],
            ['Roti Cane & Kue', 'Roti Cane Gula', 16000, 2],
            ['Roti Cane & Kue', 'Roti Cane Susu', 19000, 2],
            ['Roti Cane & Kue', 'Roti Cane Meses', 21000, 2],
            ['Roti Cane & Kue', 'Roti Cane Keju', 23000, 2],
            ['Roti Cane & Kue', 'Roti Cane Susu Keju Meses', 25000, 2],
            ['Roti Cane & Kue', 'Roti Cane Kuah Kari', 28000, 2],
            ['Roti Cane & Kue', 'Kue Khas Aceh (daun pisang)', 8000, 2],
        ];
        foreach ($menu as [$c, $n, $p, $k]) Product::create(['category' => $c, 'name' => $n, 'price' => $p, 'kitchen' => $k]);
        foreach (User::whereIn('role', ['kasir', 'koki'])->get() as $u) ShiftAssignment::create(['user_id' => $u->id, 'date' => today(), 'shift' => $u->shift]);
    }
}
