<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateQueryHistoryTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'sql_query' => [
                'type' => 'TEXT',
                'null' => false,
            ],
            'row_count' => [
                'type'       => 'INT',
                'default'    => 0,
            ],
            'execution_time' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,4',
                'default'    => 0.0000,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'success',
            ],
            'error_message' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => false,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('query_history');

        // PostgreSQL CHECK constraint (acts like ENUM)
        $this->db->query("
            ALTER TABLE query_history
            ADD CONSTRAINT chk_query_history_status
            CHECK (status IN ('success', 'error'))
        ");
    }

    public function down(): void
    {
        $this->forge->dropTable('query_history');
    }
}