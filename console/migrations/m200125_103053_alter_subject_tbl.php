<?php

use yii\db\Migration;

/**
 * Class m200125_103053_alter_subject_tbl
 */
class m200125_103053_alter_subject_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `subject`   
            ADD COLUMN `is_toc` TINYINT(1) NULL AFTER `is_iti_toc`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200125_103053_alter_subject_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200125_103053_alter_subject_tbl cannot be reverted.\n";

        return false;
    }
    */
}
