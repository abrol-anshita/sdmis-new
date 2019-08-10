<?php

use yii\db\Migration;

/**
 * Class m190810_111331_alter_student_tbl
 */
class m190810_111331_alter_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student`   
            CHANGE `enrollment` `master_name` VARCHAR(500) CHARSET latin1 COLLATE latin1_swedish_ci NULL;
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190810_111331_alter_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190810_111331_alter_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
