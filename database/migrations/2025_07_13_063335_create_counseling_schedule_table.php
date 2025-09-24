<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateCounselingScheduleTable extends Migration
{
    public function up()
    {
        // 1. First ensure the extension is available
        DB::statement('CREATE EXTENSION IF NOT EXISTS btree_gist');

        // 2. Create the immutable conversion function
        DB::statement('
            CREATE OR REPLACE FUNCTION immutable_tstzrange(timestamptz, timestamptz)
            RETURNS tstzrange
            LANGUAGE sql
            IMMUTABLE
            AS $$ SELECT tstzrange($1, $2) $$
        ');

        // 3. Create the table structure
        Schema::create('counseling_schedule', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('konselor_id')->constrained('users')->onDelete('restrict');
            $table->enum('media', ['zoom', 'chat'])->default('chat');
            $table->timestampTz('waktu_mulai');  // Using timestampTz for timezone support
            $table->timestampTz('waktu_selesai');
            $table->string('topik', 255);
            $table->enum('status', ['pending', 'confirmed', 'completed', 'canceled']);
            $table->text('testimoni')->nullable();
            $table->integer('rating')->nullable();
            $table->timestamp('testimoni_at')->nullable();
            $table->timestamps();
        });

        // 4. Add basic constraints
        DB::statement('ALTER TABLE counseling_schedule ADD CONSTRAINT chk_time_range CHECK (waktu_selesai > waktu_mulai)');
        DB::statement('ALTER TABLE counseling_schedule ADD CONSTRAINT chk_rating CHECK (rating IS NULL OR (rating BETWEEN 1 AND 5))');
        
        // 5. Add exclusion constraints using our immutable function
        DB::statement('
            ALTER TABLE counseling_schedule ADD EXCLUDE USING gist (
                user_id WITH =,
                immutable_tstzrange(waktu_mulai, waktu_selesai) WITH &&
            ) WHERE (status IN (\'pending\', \'confirmed\'))
        ');

        DB::statement('
            ALTER TABLE counseling_schedule ADD EXCLUDE USING gist (
                konselor_id WITH =,
                immutable_tstzrange(waktu_mulai, waktu_selesai) WITH &&
            ) WHERE (status IN (\'pending\', \'confirmed\'))
        ');
    }

    public function down()
    {
        // Drop constraints first
        DB::statement('ALTER TABLE counseling_schedule DROP CONSTRAINT IF EXISTS chk_time_range');
        DB::statement('ALTER TABLE counseling_schedule DROP CONSTRAINT IF EXISTS chk_rating');
        
        // Drop exclusion constraints (PostgreSQL names them automatically)
        DB::statement('
            DO $$
            BEGIN
                IF EXISTS (SELECT 1 FROM pg_constraint WHERE conname = \'counseling_schedule_user_id_waktu_mulai_excl\') THEN
                    ALTER TABLE counseling_schedule DROP CONSTRAINT counseling_schedule_user_id_waktu_mulai_excl;
                END IF;
                
                IF EXISTS (SELECT 1 FROM pg_constraint WHERE conname = \'counseling_schedule_konselor_id_waktu_mulai_excl\') THEN
                    ALTER TABLE counseling_schedule DROP CONSTRAINT counseling_schedule_konselor_id_waktu_mulai_excl;
                END IF;
            END
            $$;
        ');
        
        // Drop the function
        DB::statement('DROP FUNCTION IF EXISTS immutable_tstzrange(timestamptz, timestamptz)');
        
        // Finally drop the table
        Schema::dropIfExists('counseling_schedule');
    }
}