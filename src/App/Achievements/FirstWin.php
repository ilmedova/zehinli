<?php
declare(strict_types=1);

namespace App\Achievements;

use Assada\Achievements\Achievement;
use Services\FCM\FcmNotification;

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

    public $points = 5;

    /*
     * A small description for the achievement
     */
    public $description = 'Congratulations on your first win!';

    public function whenUnlocked($progress)
    {
        $user = auth()->user();
        $notification_sender = new FcmNotification();
    }
}
