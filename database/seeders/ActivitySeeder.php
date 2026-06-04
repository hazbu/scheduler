<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $staffUser = User::where('role', 'staff')->first();

        if (!$staffUser) {
            return;
        }

        $activities = [
            [
                'title' => 'Rapat Koordinasi Tim',
                'description' => 'Rapat koordinasi dengan tim untuk membahas progress proyek',
                'date' => '2026-06-05',
                'start_time' => '09:00',
                'end_time' => '10:30',
                'status' => 'completed',
                'kepala_status' => 'accepted',
            ],
            [
                'title' => 'Review Dokumen Proposal',
                'description' => 'Review dan revisi dokumen proposal klien',
                'date' => '2026-06-05',
                'start_time' => '11:00',
                'end_time' => '12:00',
                'status' => 'completed',
                'kepala_status' => 'accepted',
            ],
            [
                'title' => 'Testing Fitur Baru',
                'description' => 'Melakukan testing pada fitur baru aplikasi',
                'date' => '2026-06-06',
                'start_time' => '08:00',
                'end_time' => '11:00',
                'status' => 'completed',
                'kepala_status' => 'accepted',
            ],
            [
                'title' => 'Meeting dengan Klien',
                'description' => 'Diskusi kebutuhan dan requirement proyek baru',
                'date' => '2026-06-06',
                'start_time' => '14:00',
                'end_time' => '15:30',
                'status' => 'completed',
                'kepala_status' => 'pending',
            ],
            [
                'title' => 'Dokumentasi Sistem',
                'description' => 'Membuat dokumentasi teknis sistem yang baru',
                'date' => '2026-06-07',
                'start_time' => '09:00',
                'end_time' => '12:00',
                'status' => 'ongoing',
                'kepala_status' => 'pending',
            ],
            [
                'title' => 'Code Review',
                'description' => 'Review kode yang ditulis oleh tim development',
                'date' => '2026-06-07',
                'start_time' => '13:00',
                'end_time' => '14:00',
                'status' => 'ongoing',
                'kepala_status' => 'pending',
            ],
            [
                'title' => 'Workshop Training',
                'description' => 'Workshop training tentang teknologi terbaru',
                'date' => '2026-06-08',
                'start_time' => '10:00',
                'end_time' => '12:00',
                'status' => 'pending',
                'kepala_status' => 'pending',
            ],
            [
                'title' => 'Maintenance Server',
                'description' => 'Pemeliharaan dan update server production',
                'date' => '2026-06-08',
                'start_time' => '15:00',
                'end_time' => '17:00',
                'status' => 'pending',
                'kepala_status' => 'pending',
            ],
            [
                'title' => 'Konsultasi Teknis',
                'description' => 'Konsultasi teknis dengan stakeholder utama',
                'date' => '2026-06-09',
                'start_time' => '09:00',
                'end_time' => '10:00',
                'status' => 'pending',
                'kepala_status' => 'pending',
            ],
            [
                'title' => 'Planning Sprint Berikutnya',
                'description' => 'Perencanaan dan estimasi untuk sprint berikutnya',
                'date' => '2026-06-09',
                'start_time' => '14:00',
                'end_time' => '16:00',
                'status' => 'pending',
                'kepala_status' => 'pending',
            ],
        ];

        foreach ($activities as $activity) {
            Activity::create([
                'user_id' => $staffUser->id,
                'title' => $activity['title'],
                'description' => $activity['description'],
                'date' => $activity['date'],
                'start_time' => $activity['start_time'],
                'end_time' => $activity['end_time'],
                'status' => $activity['status'],
                'kepala_status' => $activity['kepala_status'],
            ]);
        }
    }
}
