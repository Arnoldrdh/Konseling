<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddIndexesToCounselingSchedule extends Migration
{
    public function up()
    {
        DB::statement('CREATE INDEX idx_counseling_user ON counseling_schedule(user_id)');
        DB::statement('CREATE INDEX idx_counseling_konselor ON counseling_schedule(konselor_id)');
        DB::statement('CREATE INDEX idx_counseling_status ON counseling_schedule(status)');
        DB::statement('CREATE INDEX idx_counseling_time_range ON counseling_schedule USING gist (tstzrange(waktu_mulai, waktu_selesai))');
    }

    public function down()
    {
        DB::statement('DROP INDEX IF EXISTS idx_counseling_user');
        DB::statement('DROP INDEX IF EXISTS idx_counseling_konselor');
        DB::statement('DROP INDEX IF EXISTS idx_counseling_status');
        DB::statement('DROP INDEX IF EXISTS idx_counseling_time_range');
    }
}