<?php

use yii\db\Migration;

/**
 * Class m180628_071822_alter_student_fees_tbl
 */
class m180628_071822_alter_student_fees_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student_fees`   
            CHANGE `module` `module` ENUM('ADMISSION','E_SERVICES') CHARSET latin1 COLLATE latin1_swedish_ci NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180628_071822_alter_student_fees_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180628_071822_alter_student_fees_tbl cannot be reverted.\n";

        return false;
    }
    */
}
