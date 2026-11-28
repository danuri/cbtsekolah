<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCbtTables extends Migration
{
    public function up()
    {
        // 1. classes
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'grade_level' => ['type' => 'VARCHAR', 'constraint' => 20],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('classes', true);

        // 2. subjects
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'code'       => ['type' => 'VARCHAR', 'constraint' => 30],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('subjects', true);

        // 3. exam_rooms
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'location_note' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'capacity'      => ['type' => 'INT', 'constraint' => 11, 'default' => 40],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('exam_rooms', true);

        // 4. users
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'username'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'password_hash'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'raw_password_card' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'full_name'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'role'              => ['type' => 'ENUM', 'constraint' => ['admin', 'teacher', 'student'], 'default' => 'student'],
            'class_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'room_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'active_session_id' => ['type' => 'VARCHAR', 'constraint' => 128, 'null' => true],
            'is_active'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->addKey('role');
        $this->forge->addKey('class_id');
        $this->forge->addKey('room_id');
        $this->forge->createTable('users', true);

        // 5. question_banks
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'teacher_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'subject_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'title'           => ['type' => 'VARCHAR', 'constraint' => 200],
            'grade_level'     => ['type' => 'VARCHAR', 'constraint' => 20],
            'description'     => ['type' => 'TEXT', 'null' => true],
            'status'          => ['type' => 'ENUM', 'constraint' => ['draft', 'ready'], 'default' => 'draft'],
            'total_questions' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'total_weight'    => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => 0.00],
            'has_essay'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'cache_version'   => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('teacher_id');
        $this->forge->addKey('subject_id');
        $this->forge->addKey('status');
        $this->forge->createTable('question_banks', true);

        // 6. stimuli
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'bank_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'title'        => ['type' => 'VARCHAR', 'constraint' => 200],
            'content_html' => ['type' => 'LONGTEXT'],
            'media_path'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('bank_id');
        $this->forge->createTable('stimuli', true);

        // 7. questions
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'bank_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'stimulus_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'order_no'        => ['type' => 'INT', 'constraint' => 11, 'default' => 1],
            'question_type'   => [
                'type'       => 'ENUM',
                'constraint' => ['single_choice', 'multiple_choice', 'true_false', 'matching', 'short_answer', 'essay'],
                'default'    => 'single_choice',
            ],
            'question_text'   => ['type' => 'LONGTEXT'],
            'media_path'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'options_json'    => ['type' => 'LONGTEXT', 'null' => true],
            'answer_key_json' => ['type' => 'LONGTEXT', 'null' => true],
            'weight'          => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 1.00],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['bank_id', 'order_no']);
        $this->forge->createTable('questions', true);

        // 8. exam_schedules
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'bank_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'exam_name'           => ['type' => 'VARCHAR', 'constraint' => 200],
            'start_time'          => ['type' => 'DATETIME'],
            'end_time'            => ['type' => 'DATETIME'],
            'duration_minutes'    => ['type' => 'INT', 'constraint' => 11, 'default' => 90],
            'target_classes_json' => ['type' => 'TEXT'],
            'target_rooms_json'   => ['type' => 'TEXT'],
            'token'               => ['type' => 'VARCHAR', 'constraint' => 10],
            'randomize_questions' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'randomize_options'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'show_score'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'max_violations'      => ['type' => 'INT', 'constraint' => 11, 'default' => 3],
            'is_active'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('bank_id');
        $this->forge->addKey('is_active');
        $this->forge->createTable('exam_schedules', true);

        // 9. exam_sessions
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'schedule_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'student_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'room_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'started_at'          => ['type' => 'DATETIME', 'null' => true],
            'finished_at'         => ['type' => 'DATETIME', 'null' => true],
            'last_sync_at'        => ['type' => 'DATETIME', 'null' => true],
            'status'              => ['type' => 'ENUM', 'constraint' => ['ongoing', 'completed', 'locked'], 'default' => 'ongoing'],
            'violation_count'     => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'question_order_json' => ['type' => 'TEXT', 'null' => true],
            'answers_json'        => ['type' => 'LONGTEXT', 'null' => true],
            'essay_scores_json'   => ['type' => 'TEXT', 'null' => true],
            'objective_score'     => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => 0.00],
            'essay_score'         => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => 0.00],
            'final_score'         => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 0.00],
            'grading_status'      => ['type' => 'ENUM', 'constraint' => ['pending_essay', 'final'], 'default' => 'final'],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['schedule_id', 'student_id']);
        $this->forge->addKey('room_id');
        $this->forge->addKey('status');
        $this->forge->createTable('exam_sessions', true);
    }

    public function down()
    {
        $this->forge->dropTable('exam_sessions', true);
        $this->forge->dropTable('exam_schedules', true);
        $this->forge->dropTable('questions', true);
        $this->forge->dropTable('stimuli', true);
        $this->forge->dropTable('question_banks', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('exam_rooms', true);
        $this->forge->dropTable('subjects', true);
        $this->forge->dropTable('classes', true);
    }
}
