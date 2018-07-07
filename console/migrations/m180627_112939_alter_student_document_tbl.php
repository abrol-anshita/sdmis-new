<?php

use yii\db\Migration;

/**
 * Class m180627_112939_alter_student_document_tbl
 */
class m180627_112939_alter_student_document_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
//        $this->db->createCommand('ALTER TABLE `student_document`   
//            ADD COLUMN `is_active` TINYINT(1) NULL AFTER `approved_date`,
//            ADD COLUMN `is_deleted` TINYINT(1) NULL AFTER `is_active`,
//            ADD COLUMN `created_on` INT NULL AFTER `is_deleted`,
//            ADD COLUMN `created_by` INT NULL AFTER `created_on`,
//            ADD COLUMN `modified_on` INT NULL AFTER `created_by`,
//            ADD COLUMN `modified_by` INT NULL AFTER `modified_on`;')->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180627_112939_alter_student_document_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180627_112939_alter_student_document_tbl cannot be reverted.\n";

        return false;
    }
    */
}
