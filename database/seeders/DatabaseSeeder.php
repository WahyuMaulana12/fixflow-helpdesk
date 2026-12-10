<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Department;
use App\Models\Ticket;
use App\Models\TicketReply;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();

        // 1. Data Divisi / Departemen
        $fin = Department::create(['name' => 'Keuangan & Akunting', 'code' => 'FIN']);
        $hrd = Department::create(['name' => 'Human Resources (HRD)', 'code' => 'HRD']);
        $wh  = Department::create(['name' => 'Gudang & Logistik', 'code' => 'WH']);
        $ops = Department::create(['name' => 'Operasional & Produksi', 'code' => 'OPS']);

        // 2. Data Kategori Kendala & Target SLA
        $net = Category::create(['name' => 'Jaringan & Wi-Fi', 'sla_hours' => 2]);
        $hw  = Category::create(['name' => 'Hardware & Laptop', 'sla_hours' => 4]);
        $sw  = Category::create(['name' => 'Software & Aplikasi', 'sla_hours' => 3]);
        $acc = Category::create(['name' => 'Akun & Email Kantor', 'sla_hours' => 1]);

        // 3. Contoh Tiket Awal
        $ticket1 = Ticket::create([
            'requester_name'  => 'Budi Santoso',
            'requester_email' => 'budi.fin@perusahaan.test',
            'department_id'   => $fin->id,
            'category_id'     => $net->id,
            'subject'         => 'Koneksi Wi-Fi Ruang Keuangan Sering Terputus',
            'description'     => 'Sejak pukul 08.00 pagi koneksi Wi-Fi di lantai 2 sering RTO sehingga akses ke sistem akuntansi terhambat.',
            'priority'        => 'high',
            'status'          => 'in_progress',
            'assigned_to'     => $admin?->id,
        ]);

        TicketReply::create([
            'ticket_id'   => $ticket1->id,
            'sender_type' => 'agent',
            'sender_name' => $admin?->name ?? 'IT Support',
            'message'     => 'Halo Pak Budi, laporan sudah diterima. Tim IT sedang mengecek kondisi Access Point di lantai 2.',
        ]);

        Ticket::create([
            'requester_name'  => 'Siti Aminah',
            'requester_email' => 'siti.hrd@perusahaan.test',
            'department_id'   => $hrd->id,
            'category_id'     => $hw->id,
            'subject'         => 'Printer Ruang HRD Tidak Mau Menarik Kertas',
            'description'     => 'Lampu indikator kertas berkedip oranye meskipun baki kertas sudah diisi penuh.',
            'priority'        => 'medium',
            'status'          => 'open',
        ]);

        Ticket::create([
            'requester_name'  => 'Rizky Pratama',
            'requester_email' => 'rizky.wh@perusahaan.test',
            'department_id'   => $wh->id,
            'category_id'     => $acc->id,
            'subject'         => 'Reset Password Email & Akun ERP Gudang',
            'description'     => 'Akun terkunci setelah 3 kali salah memasukkan kata sandi pagi ini.',
            'priority'        => 'urgent',
            'status'          => 'resolved',
            'assigned_to'     => $admin?->id,
        ]);
    }
}
