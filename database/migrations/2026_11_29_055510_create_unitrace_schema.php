<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus tabel users bawaan Laravel karena digantikan skema users UniTrace
        Schema::dropIfExists('users');

        DB::unprepared(<<<'SQL'
            -- ---------- ENUM ----------
            CREATE TYPE user_role AS ENUM (
              'mahasiswa','staf_akademik','dosen_wali','kaprodi','admin_fakultas','pimpinan_fakultas'
            );
            CREATE TYPE service_mode   AS ENUM ('online_penuh','hybrid');
            CREATE TYPE request_status AS ENUM ('baru','diproses','ditahan','selesai');
            CREATE TYPE doc_status     AS ENUM ('belum_ada','lengkap','offline');
            CREATE TYPE course_action  AS ENUM ('tambah','batal');
            CREATE TYPE history_action AS ENUM (
              'diajukan','dokumen_lengkap','ditahan','dilanjutkan',
              'minta_revisi','disetujui','selesai'
            );

            -- ---------- MASTER ORGANISASI ----------
            CREATE TABLE faculties (
              id         BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
              code       VARCHAR(20)  NOT NULL UNIQUE,
              name       VARCHAR(150) NOT NULL
            );

            CREATE TABLE study_programs (
              id         BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
              faculty_id BIGINT NOT NULL REFERENCES faculties(id),
              code       VARCHAR(20)  NOT NULL UNIQUE,
              name       VARCHAR(150) NOT NULL
            );

            -- ---------- USERS ----------
            CREATE TABLE users (
              id               BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
              identifier       VARCHAR(30)  NOT NULL UNIQUE,
              name             VARCHAR(150) NOT NULL,
              email            VARCHAR(150) NOT NULL UNIQUE,
              password         VARCHAR(255) NOT NULL,
              role             user_role    NOT NULL,
              study_program_id BIGINT REFERENCES study_programs(id),
              advisor_id       BIGINT REFERENCES users(id),
              is_active        BOOLEAN NOT NULL DEFAULT TRUE,
              remember_token   VARCHAR(100),
              created_at       TIMESTAMPTZ NOT NULL DEFAULT now(),
              updated_at       TIMESTAMPTZ NOT NULL DEFAULT now(),
              CONSTRAINT chk_advisor_only_student CHECK (advisor_id IS NULL OR role = 'mahasiswa')
            );
            CREATE INDEX idx_users_role    ON users(role);
            CREATE INDEX idx_users_advisor ON users(advisor_id);

            -- ---------- KATALOG LAYANAN & WORKFLOW ----------
            CREATE TABLE services (
              id                     BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
              faculty_id             BIGINT NOT NULL REFERENCES faculties(id),
              code                   VARCHAR(30)  NOT NULL UNIQUE,
              name                   VARCHAR(150) NOT NULL,
              mode                   service_mode NOT NULL,
              estimated_working_days SMALLINT NOT NULL,
              flow_summary           VARCHAR(255),
              is_active              BOOLEAN NOT NULL DEFAULT TRUE
            );

            CREATE TABLE service_stages (
              id               BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
              service_id       BIGINT NOT NULL REFERENCES services(id) ON DELETE CASCADE,
              position         SMALLINT NOT NULL,
              name             VARCHAR(100) NOT NULL,
              responsible_role user_role NOT NULL,
              target_days      SMALLINT NOT NULL,
              is_offline       BOOLEAN NOT NULL DEFAULT FALSE,
              UNIQUE (service_id, position)
            );

            CREATE TABLE service_documents (
              id          BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
              service_id  BIGINT NOT NULL REFERENCES services(id) ON DELETE CASCADE,
              name        VARCHAR(150) NOT NULL,
              is_offline  BOOLEAN NOT NULL DEFAULT FALSE,
              max_size_kb INTEGER NOT NULL DEFAULT 2048,
              position    SMALLINT NOT NULL DEFAULT 1
            );

            CREATE TABLE hold_reasons (
              id         BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
              service_id BIGINT NOT NULL REFERENCES services(id) ON DELETE CASCADE,
              label      VARCHAR(200) NOT NULL,
              is_active  BOOLEAN NOT NULL DEFAULT TRUE
            );

            -- ---------- PENGAJUAN ----------
            CREATE SEQUENCE request_no_seq START 1;

            CREATE TABLE requests (
              id                BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
              tracking_number   VARCHAR(20) NOT NULL UNIQUE
                                DEFAULT 'UT-' || to_char(now(),'YYYY') || '-' || lpad(nextval('request_no_seq')::text, 4, '0'),
              student_id        BIGINT NOT NULL REFERENCES users(id),
              service_id        BIGINT NOT NULL REFERENCES services(id),
              academic_term     VARCHAR(20) NOT NULL,
              reason            TEXT,
              data_consent      BOOLEAN NOT NULL DEFAULT FALSE,
              status            request_status NOT NULL DEFAULT 'baru',
              current_stage_id  BIGINT REFERENCES service_stages(id),
              hold_reason_id    BIGINT REFERENCES hold_reasons(id),
              submitted_at      TIMESTAMPTZ NOT NULL DEFAULT now(),
              estimated_done_at DATE,
              completed_at      TIMESTAMPTZ,
              created_at        TIMESTAMPTZ NOT NULL DEFAULT now(),
              updated_at        TIMESTAMPTZ NOT NULL DEFAULT now(),
              CONSTRAINT chk_hold_needs_reason CHECK (status <> 'ditahan' OR hold_reason_id IS NOT NULL)
            );
            CREATE INDEX idx_requests_student ON requests(student_id);
            CREATE INDEX idx_requests_status  ON requests(status, current_stage_id);

            CREATE TABLE request_course_changes (
              id          BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
              request_id  BIGINT NOT NULL REFERENCES requests(id) ON DELETE CASCADE,
              action      course_action NOT NULL,
              course_code VARCHAR(20)  NOT NULL,
              course_name VARCHAR(150) NOT NULL,
              credits     SMALLINT NOT NULL
            );

            CREATE TABLE request_documents (
              id                  BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
              request_id          BIGINT NOT NULL REFERENCES requests(id) ON DELETE CASCADE,
              service_document_id BIGINT NOT NULL REFERENCES service_documents(id),
              status              doc_status NOT NULL DEFAULT 'belum_ada',
              file_name           VARCHAR(255),
              file_path           VARCHAR(500),
              file_size_kb        INTEGER,
              uploaded_at         TIMESTAMPTZ,
              UNIQUE (request_id, service_document_id)
            );

            -- ---------- RIWAYAT STATUS ----------
            CREATE TABLE request_status_history (
              id             BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
              request_id     BIGINT NOT NULL REFERENCES requests(id) ON DELETE CASCADE,
              stage_id       BIGINT REFERENCES service_stages(id),
              action         history_action NOT NULL,
              from_status    request_status,
              to_status      request_status NOT NULL,
              actor_id       BIGINT REFERENCES users(id),
              hold_reason_id BIGINT REFERENCES hold_reasons(id),
              note           TEXT,
              created_at     TIMESTAMPTZ NOT NULL DEFAULT now(),
              CONSTRAINT chk_hold_history_reason CHECK (action <> 'ditahan' OR hold_reason_id IS NOT NULL)
            );
            CREATE INDEX idx_history_request ON request_status_history(request_id, created_at);

            -- ---------- WAKTU PER TAHAP ----------
            CREATE TABLE request_stage_logs (
              id         BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
              request_id BIGINT NOT NULL REFERENCES requests(id) ON DELETE CASCADE,
              stage_id   BIGINT NOT NULL REFERENCES service_stages(id),
              entered_at TIMESTAMPTZ NOT NULL DEFAULT now(),
              left_at    TIMESTAMPTZ
            );
            CREATE INDEX idx_stage_logs_open ON request_stage_logs(stage_id) WHERE left_at IS NULL;

            -- ---------- NOTIFIKASI ----------
            CREATE TABLE notifications (
              id            BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
              user_id       BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
              request_id    BIGINT REFERENCES requests(id) ON DELETE CASCADE,
              type          VARCHAR(30) NOT NULL,
              title         VARCHAR(200) NOT NULL,
              body          TEXT NOT NULL,
              email_sent_at TIMESTAMPTZ,
              read_at       TIMESTAMPTZ,
              created_at    TIMESTAMPTZ NOT NULL DEFAULT now()
            );
            CREATE INDEX idx_notif_user_unread ON notifications(user_id) WHERE read_at IS NULL;

            -- ---------- VIEW LAPORAN ----------
            CREATE VIEW v_stage_wait AS
            SELECT r.tracking_number,
                   sv.name  AS layanan,
                   st.name  AS tahap,
                   st.target_days,
                   ROUND((EXTRACT(EPOCH FROM (COALESCE(l.left_at, now()) - l.entered_at)) / 86400)::numeric, 1) AS wait_days,
                   (EXTRACT(EPOCH FROM (COALESCE(l.left_at, now()) - l.entered_at)) / 86400) > st.target_days AS lewat_target,
                   l.left_at IS NULL AS masih_berjalan
            FROM request_stage_logs l
            JOIN requests r        ON r.id  = l.request_id
            JOIN service_stages st ON st.id = l.stage_id
            JOIN services sv       ON sv.id = st.service_id;
        SQL);
    }

    public function down(): void
    {
        DB::unprepared(<<<'SQL'
            DROP VIEW IF EXISTS v_stage_wait;
            DROP TABLE IF EXISTS notifications, request_stage_logs, request_status_history,
                request_documents, request_course_changes, requests, hold_reasons,
                service_documents, service_stages, services, users, study_programs, faculties CASCADE;
            DROP SEQUENCE IF EXISTS request_no_seq;
            DROP TYPE IF EXISTS history_action, course_action, doc_status, request_status, service_mode, user_role;
        SQL);
    }
};