<?php

use yii\db\Migration;

/**
 * Class m211011_073031_alter_tbl_student
 */
class m211011_073031_alter_tbl_student extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->craeteCommand("ALTER TABLE `sdmis`.`student`   
        ADD COLUMN `is_books_received` TINYINT(1) NULL AFTER `is_books_sent`,
        ADD COLUMN `books_received_response_date` DATE NULL AFTER `is_books_received`;      
      ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m211011_073031_alter_tbl_student cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m211011_073031_alter_tbl_student cannot be reverted.\n";

        return false;
    }
    */
}
