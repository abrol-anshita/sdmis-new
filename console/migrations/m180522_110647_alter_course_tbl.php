<?php

use yii\db\Migration;

/**
 * Class m180522_110647_alter_course_tbl
 */
class m180522_110647_alter_course_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `course`   
            CHANGE `code` `code` SMALLINT(10) NOT NULL  FIRST;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180522_110647_alter_course_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180522_110647_alter_course_tbl cannot be reverted.\n";

        return false;
    }
    */
}
