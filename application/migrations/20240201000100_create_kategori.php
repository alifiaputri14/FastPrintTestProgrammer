<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_kategori extends CI_Migration
{
    public function up()
    {
        $this->dbforge->add_field([
            'id_kategori' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => TRUE,
                'auto_increment' => TRUE
            ],
            'nama_kategori' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ]
        ]);

        $this->dbforge->add_key('id_kategori', TRUE);
        $this->dbforge->create_table('kategori');
    }

    public function down()
    {
        $this->dbforge->drop_table('kategori');
    }
}
