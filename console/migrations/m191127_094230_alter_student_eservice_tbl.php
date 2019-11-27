<?php

use yii\db\Migration;

/**
 * Class m191127_094230_alter_student_eservice_tbl
 */
class m191127_094230_alter_student_eservice_tbl extends Migration
{

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `student_eservice`   
            CHANGE `previous_details` `previous_details` VARCHAR(1000) CHARSET latin1 COLLATE latin1_swedish_ci NULL,
            CHANGE `updated_details` `updated_details` VARCHAR(1000) CHARSET latin1 COLLATE latin1_swedish_ci NULL;")
                ->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m191127_094230_alter_student_eservice_tbl cannot be reverted.\n";

        return false;
    }

    /*
      // Use up()/down() to run migration code without a transaction.
      public function up()
      {

      }

      public function down()
      {
      echo "m191127_094230_alter_student_eservice_tbl cannot be reverted.\n";

      return false;
      }
     */
}
