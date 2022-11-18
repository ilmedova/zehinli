<?php
declare(strict_types=1);

namespace App\Achievements;

use Assada\Achievements\Achievement;

/**
 * Class Registered
 *
 * @package App\Achievements
 */
class ImageUploaded extends Achievement
{
    /*
     * The achievement name
     */
    public $name = 'ImageUploaded';

    /*
     * A small description for the achievement
     */
    public $description = 'Congratulations you have uploaded your image!';

    public function whenUnlocked($progress)
    {

    }
}
