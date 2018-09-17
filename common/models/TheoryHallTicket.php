<?php


namespace common\models;

use Yii;
use common\models\base\TheoryHallTicket as BaseTheoryHallTicket;

/**
 * Description of TheoryHallTicket
 *
 * @author Pawan Kumar
 */
class TheoryHallTicket extends BaseTheoryHallTicket
{
    public static function primaryKey()
    {
        return ['ROLLNO_N'];
    }
}
