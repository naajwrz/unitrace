<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::unprepared(<<<'SQL'
            INSERT INTO faculties (code, name) VALUES ('FAK-RUJUKAN', 'Fakultas rujukan');

            INSERT INTO services (faculty_id, code, name, mode, estimated_working_days, flow_summary)
            SELECT f.id, v.code, v.name, v.mode::service_mode, v.days, v.flow
            FROM faculties f,
            (VALUES
              ('SURAT_AKTIF','Surat keterangan aktif kuliah','online_penuh',2,'bagian akademik → terbit PDF'),
              ('PERUBAHAN_KRS','Perubahan KRS','hybrid',5,'bagian akademik → dosen wali → Kaprodi')
            ) AS v(code,name,mode,days,flow)
            WHERE f.code = 'FAK-RUJUKAN';

            INSERT INTO service_stages (service_id, position, name, responsible_role, target_days, is_offline)
            SELECT s.id, v.pos, v.name, v.role::user_role, v.days, v.offline
            FROM services s
            JOIN (VALUES
              ('SURAT_AKTIF',   1,'Pemeriksaan dokumen',    'staf_akademik',1,FALSE),
              ('SURAT_AKTIF',   2,'Penerbitan surat (PDF)', 'staf_akademik',1,FALSE),
              ('PERUBAHAN_KRS', 1,'Pemeriksaan dokumen',    'staf_akademik',1,FALSE),
              ('PERUBAHAN_KRS', 2,'Persetujuan dosen wali', 'dosen_wali',   2,TRUE),
              ('PERUBAHAN_KRS', 3,'Persetujuan Kaprodi',    'kaprodi',      1,FALSE),
              ('PERUBAHAN_KRS', 4,'Pembaruan KRS',          'staf_akademik',1,FALSE)
            ) AS v(code,pos,name,role,days,offline) ON s.code = v.code;

            INSERT INTO service_documents (service_id, name, is_offline, position)
            SELECT s.id, v.name, v.offline, v.pos
            FROM services s
            JOIN (VALUES
              ('SURAT_AKTIF',   'Scan kartu tanda mahasiswa',                         FALSE,1),
              ('SURAT_AKTIF',   'Bukti pembayaran UKT semester ini',                  FALSE,2),
              ('PERUBAHAN_KRS', 'KRS saat ini',                                       FALSE,1),
              ('PERUBAHAN_KRS', 'Transkrip nilai terbaru',                            FALSE,2),
              ('PERUBAHAN_KRS', 'Form perubahan bertanda tangan dosen wali (offline)',TRUE, 3)
            ) AS v(code,name,offline,pos) ON s.code = v.code;

            INSERT INTO hold_reasons (service_id, label)
            SELECT s.id, v.label
            FROM services s
            JOIN (VALUES
              ('SURAT_AKTIF',  'Bukti pembayaran UKT belum terbaca'),
              ('SURAT_AKTIF',  'Scan KTM tidak sesuai'),
              ('PERUBAHAN_KRS','Transkrip nilai terbaru belum diunggah'),
              ('PERUBAHAN_KRS','Dokumen tidak terbaca'),
              ('PERUBAHAN_KRS','Versi formulir tidak sesuai'),
              ('PERUBAHAN_KRS','Menunggu tanda tangan')
            ) AS v(code,label) ON s.code = v.code;
        SQL);
    }
}