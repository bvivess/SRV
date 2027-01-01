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
            $table->foreignId('matchday_id')->constrained('matchdays','id')->onUpdate('restrict')->onDelete('restrict');
            $table->foreignId('team_id_home')->constrained('teams','id')->onUpdate('restrict')->onDelete('restrict');
            $table->foreignId('team_id_away')->constrained('teams','id')->onUpdate('restrict')->onDelete('restrict');    
            $table->integer('goals_home');
            $table->integer('goals_away');
            $table->integer('totalScore')->default(0);
            $table->integer('countScore')->default(0);

            $table->timestamps();

            //$table->unique(['matchday_id', 'team_id_home', 'team_id_away']);  // error en JSON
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

                INSERT INTO league_standings
                    (team_id, points, goals_scored, goals_against, created_at, updated_at)
                VALUES
                    (NEW.team_id_home, 0, 0, 0, NOW(), NOW()),
                    (NEW.team_id_away, 0, 0, 0, NOW(), NOW())
                ON DUPLICATE KEY UPDATE
                    team_id = team_id;

                UPDATE league_standings
                SET points = points +
                        CASE
                            WHEN NEW.goals_home > NEW.goals_away THEN 3
                            WHEN NEW.goals_home = NEW.goals_away THEN 1
                            ELSE 0
                        END,
                    goals_scored = goals_scored + NEW.goals_home,
                    goals_against = goals_against + NEW.goals_away,
                    updated_at = NOW()
                WHERE team_id = NEW.team_id_home;

                UPDATE league_standings
                SET points = points +
                        CASE
                            WHEN NEW.goals_away > NEW.goals_home THEN 3
                            WHEN NEW.goals_away = NEW.goals_home THEN 1
                            ELSE 0
                        END,
                    goals_scored = goals_scored + NEW.goals_away,
                    goals_against = goals_against + NEW.goals_home,
                    updated_at = NOW()
                WHERE team_id = NEW.team_id_away;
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

                IF (NEW.goals_home != OLD.goals_home OR NEW.goals_away != OLD.goals_away) THEN
                    UPDATE league_standings
                    SET points = points +
                            CASE
                                WHEN NEW.goals_home > NEW.goals_away THEN 3
                                WHEN NEW.goals_home = NEW.goals_away THEN 1
                                ELSE 0
                            END -
                            CASE
                                WHEN OLD.goals_home > OLD.goals_away THEN 3
                                WHEN OLD.goals_home = OLD.goals_away THEN 1
                                ELSE 0
                            END,
                        goals_scored = goals_scored + NEW.goals_home - OLD.goals_home,
                        goals_against = goals_against + NEW.goals_away - OLD.goals_away,
                        updated_at = NOW()
                    WHERE team_id = NEW.team_id_home;

                    UPDATE league_standings
                    SET points = points +
                            CASE
                                WHEN NEW.goals_away > NEW.goals_home THEN 3
                                WHEN NEW.goals_away = NEW.goals_home THEN 1
                                ELSE 0
                            END -
                            CASE
                                WHEN OLD.goals_away > OLD.goals_home THEN 3
                                WHEN OLD.goals_away = OLD.goals_home THEN 1
                                ELSE 0
                            END,
                        goals_scored = goals_scored + NEW.goals_away - OLD.goals_away,
                        goals_against = goals_against + NEW.goals_home - OLD.goals_home,
                        updated_at = NOW()
                    WHERE team_id = NEW.team_id_away;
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

                UPDATE league_standings
                SET points = points -
                        CASE
                            WHEN OLD.goals_home > OLD.goals_away THEN 3
                            WHEN OLD.goals_home = OLD.goals_away THEN 1
                            ELSE 0
                        END,
                    goals_scored = goals_scored - OLD.goals_home,
                    goals_against = goals_against - OLD.goals_away,
                    updated_at = NOW()
                WHERE team_id = OLD.team_id_home;

                UPDATE league_standings
                SET points = points -
                        CASE
                            WHEN OLD.goals_away > OLD.goals_home THEN 3
                            WHEN OLD.goals_away = OLD.goals_home THEN 1
                            ELSE 0
                        END,
                    goals_scored = goals_scored - OLD.goals_away,
                    goals_against = goals_against - OLD.goals_home,
                    updated_at = NOW()
                WHERE team_id = OLD.team_id_away;
            END;
        ');

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP TRIGGER IF EXISTS update_scores_after_insert_events');
        DB::statement('DROP TRIGGER IF EXISTS update_scores_after_update_events');
        DB::statement('DROP TRIGGER IF EXISTS update_scores_after_delete_events');
        Schema::dropIfExists('events');
    }
};
