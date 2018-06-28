<?php

use yii\db\Migration;

/**
 * Class m180628_072908_alter_exam_center_tbl
 */
class m180628_072908_alter_exam_center_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `exam_center`   
            DROP COLUMN `user_id`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180628_072908_alter_exam_center_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180628_072908_alter_exam_center_tbl cannot be reverted.\n";

        return false;
    }
    */
}
