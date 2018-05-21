<?php

use yii\db\Migration;

/**
 * Class m180519_080322_alter_course_tbl
 */
class m180519_080322_alter_course_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `course_group_subject`  
            DROP FOREIGN KEY `course_group_subject_course_id`;")->execute();
        
        $this->db->createCommand("ALTER TABLE `course`   
            DROP COLUMN `id`;
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180519_080322_alter_course_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180519_080322_alter_course_tbl cannot be reverted.\n";

        return false;
    }
    */
}
