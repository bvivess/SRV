<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->date('day');
            $table->time('hour');
            $table->foreignId('matchday_id')->constrained()->onUpdate('restrict')->onDelete('restrict');
            $table->foreignId('team_id_home')->constrained('teams','id')->onUpdate('restrict')->onDelete('restrict');
            $table->foreignId('team_id_away')->constrained('teams','id')->onUpdate('restrict')->onDelete('restrict');    
            $table->integer('goals_home')->default(0);
            $table->integer('goals_away')->default(0);
            $table->integer('totalScore')->default(0);
            $table->integer('countScore')->default(0);

            $table->timestamps();

            $table->unique(['matchday_id', 'team_id_home', 'team_id_away']);
        });

        DB::statement('
            CREATE TRIGGER update_scores_after_insert_events
            AFTER INSERT ON events
            FOR EACH ROW
            BEGIN
                UPDATE matchdays
                SET totalScore = totalScore + IFNULL(NEW.totalScore, 0),
                    countScore = countScore + 1,
                    updated_at = NOW()
                WHERE id = NEW.matchday_id;
            END;
        ');

        DB::statement('
            CREATE TRIGGER update_scores_after_update_events
            AFTER UPDATE ON events
            FOR EACH ROW
            BEGIN
                IF (NEW.totalScore != OLD.totalScore) THEN
                    UPDATE matchdays
                    SET totalScore = totalScore + IFNULL(NEW.totalScore, 0) - IFNULL(OLD.totalScore, 0),
                        updated_at = NOW()
                    WHERE id = NEW.matchday_id;
                END IF;
            END;
        ');

        DB::statement('
            CREATE TRIGGER update_scores_after_delete_events
            AFTER DELETE ON events
            FOR EACH ROW
            BEGIN
                UPDATE matchdays
                SET totalScore = totalScore - IFNULL(OLD.totalScore, 0),
                    countScore = countScore - 1,
                    updated_at = NOW()
                WHERE id = OLD.matchday_id;
            END;
        ');

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
