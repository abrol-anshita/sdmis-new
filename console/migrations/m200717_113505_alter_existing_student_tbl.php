<?php

use yii\db\Migration;

/**
 * Class m200717_113505_alter_existing_student_tbl
 */
class m200717_113505_alter_existing_student_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `existing_student`   
            ADD COLUMN `id` INT(11) NOT NULL AUTO_INCREMENT FIRST,
            ADD COLUMN `is_tma_student` TINYINT(1) NULL AFTER `PREX`, 
            ADD PRIMARY KEY (`id`),
            DROP INDEX `ENROL_N`,
            ADD  UNIQUE INDEX `ENROL_N` (`ENROL_N`);")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200717_113505_alter_existing_student_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200717_113505_alter_existing_student_tbl cannot be reverted.\n";

        return false;
    }
    */
}
