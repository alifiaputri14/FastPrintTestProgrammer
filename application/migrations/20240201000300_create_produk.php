<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Create_produk extends CI_Migration
{
    public function up()
    {
        $this->dbforge->add_field([
            'id_produk' => [
                'type' => 'INT',
                'constraint' => 11
            ],
            'nama_produk' => [
                'type' => 'VARCHAR',
                'constraint' => 150
            ],
            'harga' => [
                'type' => 'INT',
                'constraint' => 11
            ],
            'kategori_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => TRUE
            ],
            'status_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => TRUE
            ]
        ]);

        $this->dbforge->add_key('id_produk', TRUE);
        $this->dbforge->create_table('produk', TRUE, ['ENGINE' => 'InnoDB']);

        $this->db->query(
            'ALTER TABLE produk 
             ADD CONSTRAINT fk_produk_kategori 
             FOREIGN KEY (kategori_id) REFERENCES kategori(id_kategori)
             ON UPDATE CASCADE ON DELETE RESTRICT'
        );

        $this->db->query(
            'ALTER TABLE produk 
             ADD CONSTRAINT fk_produk_status 
             FOREIGN KEY (status_id) REFERENCES status(id_status)
             ON UPDATE CASCADE ON DELETE RESTRICT'
        );
    }

    public function down()
    {
        $this->db->query('ALTER TABLE produk DROP FOREIGN KEY fk_produk_kategori');
        $this->db->query('ALTER TABLE produk DROP FOREIGN KEY fk_produk_status');
        $this->dbforge->drop_table('produk');
    }
}
