<?php
declare(strict_types=1);

namespace App\Achievements;

use Assada\Achievements\Achievement;

/**
 * Class Registered
 *
 * @package App\Achievements
 */
class FirstWin extends Achievement
{
    /*
     * The achievement name
     */
    public $name = 'FirstWin';

    /*
     * A small description for the achievement
     */
    public $description = 'Congratulations on your first win!';
}
