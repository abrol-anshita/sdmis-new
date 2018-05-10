<?php

use yii\db\Migration;

/**
 * Class m180510_101621_alter_course_group_tbl
 */
class m180510_101621_alter_course_group_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand(" ALTER TABLE `course_group` ADD CONSTRAINT `course_group_parent_id` FOREIGN KEY (`parent_id`) REFERENCES `course_group`(`id`) ON UPDATE NO ACTION ON DELETE CASCADE; ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180510_101621_alter_course_group_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180510_101621_alter_course_group_tbl cannot be reverted.\n";

        return false;
    }
    */
}
