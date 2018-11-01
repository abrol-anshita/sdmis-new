<?php

use yii\db\Migration;

/**
 * Class m181004_115612_student_eservice
 */
class m181004_115612_student_eservice extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
//         $this->db->createCommand("ALTER TABLE `student_eservice` 
//            ADD COLUMN `delivery_mode` INT(1) NULL DEFAULT NULL AFTER `updated_details`")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m181004_115612_student_eservice cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m181004_115612_student_eservice cannot be reverted.\n";

        return false;
    }
    */
}
