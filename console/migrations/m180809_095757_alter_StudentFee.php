<?php

use yii\db\Migration;

/**
 * Class m180809_095757_alter_StudentFee
 */
class m180809_095757_alter_StudentFee extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student_fee` CHANGE `module` `module` ENUM('ADMISSION','E_SERVICES','REGISTRATION','SHORT_FEE','RE_APPEAR') CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180809_095757_alter_StudentFee cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180809_095757_alter_StudentFee cannot be reverted.\n";

        return false;
    }
    */
}
