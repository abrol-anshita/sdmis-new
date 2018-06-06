<?php

use yii\db\Migration;

/**
 * Class m180606_112708_alter_student_document_tbl
 */
class m180606_112708_alter_student_document_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student_document`   
            ADD COLUMN `type` TINYINT NULL AFTER `media_id`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180606_112708_alter_student_document_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180606_112708_alter_student_document_tbl cannot be reverted.\n";

        return false;
    }
    */
}
