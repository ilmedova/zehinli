<?php

namespace App\Http\Controllers\Admin\Charts;

use Backpack\CRUD\app\Http\Controllers\ChartController;
use ConsoleTVs\Charts\Classes\Chartjs\Chart;
use Domain\Users\Models\User;

/**
 * Class DevicesChartController
 * @package App\Http\Controllers\Admin\Charts
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class DevicesChartController extends \Backpack\CRUD\app\Http\Controllers\ChartController
{
    public function setup()
    {
        $this->chart = new Chart();
        $android_users = User::where('device', 'android')->count();
        $ios_users = User::where('device', 'ios')->count();
        $web_users = User::where('device', 'web')->count();

        $this->chart->dataset('Devices', 'pie', [$android_users, $ios_users, $web_users])
                    ->backgroundColor([
                        'rgb(70, 127, 208)',
                        'rgb(66, 186, 150)',
                        'rgb(255, 193, 7)',
                    ]);

        // OPTIONAL
        $this->chart->displayAxes(false);
        $this->chart->displayLegend(true);

        // MANDATORY. Set the labels for the dataset points
        $this->chart->labels(['Android users', 'iOS users', 'Web users']);
    }
}
