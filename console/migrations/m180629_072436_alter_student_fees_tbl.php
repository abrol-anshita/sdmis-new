<?php

use yii\db\Migration;

/**
 * Class m180629_072436_alter_student_fees_tbl
 */
class m180629_072436_alter_student_fees_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student_fees`   
            CHANGE `cteated_by` `created_by` INT(11) NULL;
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180629_072436_alter_student_fees_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180629_072436_alter_student_fees_tbl cannot be reverted.\n";

        return false;
    }
    */
}
