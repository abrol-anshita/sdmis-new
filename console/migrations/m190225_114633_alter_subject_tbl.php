<?php

use yii\db\Migration;

/**
 * Class m190225_114633_alter_subject_tbl
 */
class m190225_114633_alter_subject_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("ALTER TABLE `subject`   
            ADD COLUMN `tma_max_marks` SMALLINT(3) NULL AFTER `is_pilot`,
            ADD COLUMN `tma_min_marks` SMALLINT(3) NULL AFTER `tma_max_marks`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190225_114633_alter_subject_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190225_114633_alter_subject_tbl cannot be reverted.\n";

        return false;
    }
    */
}
