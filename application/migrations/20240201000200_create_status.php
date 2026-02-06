<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_status extends CI_Migration
{
    public function up()
    {
        $this->dbforge->add_field([
            'id_status' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ],
            'nama_status' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ]
        ]);

        $this->dbforge->add_key('id_status', TRUE);
        $this->dbforge->create_table('status');
    }

    public function down()
    {
        $this->dbforge->drop_table('status');
    }
}
