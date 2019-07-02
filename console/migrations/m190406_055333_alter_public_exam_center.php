<?php

use yii\db\Migration;

/**
 * Class m190406_055333_alter_public_exam_center
 */
class m190406_055333_alter_public_exam_center extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("ALTER TABLE `nios_v5`.`public_exam_center`   
            ADD COLUMN `public_exam_center_type` TINYINT(1) DEFAULT 0  NOT NULL AFTER `head_desig`;")
        ->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190406_055333_alter_public_exam_center cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190406_055333_alter_public_exam_center cannot be reverted.\n";

        return false;
    }
    */
}
