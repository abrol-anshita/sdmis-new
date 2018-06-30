<?php

use yii\db\Migration;

/**
 * Class m180630_055319_alter_medium_tbl
 */
class m180630_055319_alter_medium_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `medium`   
            DROP COLUMN `course_code`, 
            DROP INDEX `medium_course_code`,
            DROP FOREIGN KEY `medium_course_code`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180630_055319_alter_medium_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180630_055319_alter_medium_tbl cannot be reverted.\n";

        return false;
    }
    */
}
