<?php

use yii\db\Migration;

/**
 * Class m180802_120700_alter_student_fee_tbl
 */
class m180802_120700_alter_student_fee_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student_fee`   
            CHANGE `module` `module` ENUM('ADMISSION','E_SERVICES','REGISTRATION','SHORT_FEE') CHARSET latin1 COLLATE latin1_swedish_ci NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180802_120700_alter_student_fee_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180802_120700_alter_student_fee_tbl cannot be reverted.\n";

        return false;
    }
    */
}
