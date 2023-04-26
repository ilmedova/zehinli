<?php

use Illuminate\Support\Facades\Route;

// --------------------------
// Custom Backpack Routes
// --------------------------
// This route file is loaded automatically by Backpack\Base.
// Routes you generate using Backpack\Generators will be placed here.

Route::group([
    'prefix'     => config('backpack.base.route_prefix', 'admin'),
    'middleware' => array_merge(
        (array) config('backpack.base.web_middleware', 'web'),
        (array) config('backpack.base.middleware_key', 'admin')
    ),
    'namespace'  => 'App\Http\Controllers\Admin',
], function () { // custom admin routes
    Route::crud('otp', 'OtpCrudController');
    Route::crud('league', 'LeagueCrudController');
    Route::crud('quiz', 'QuizCrudController');
    Route::crud('question', 'QuestionCrudController');
    Route::crud('variant', 'VariantCrudController');
    Route::crud('prize', 'PrizeCrudController');
    Route::crud('rank', 'RankCrudController');
    Route::get('charts/new-users', 'Charts\NewUsersChartController@response')->name('charts.new-users.index');
    Route::get('charts/devices', 'Charts\DevicesChartController@response')->name('charts.devices.index');
    Route::crud('author', 'AuthorCrudController');
    Route::crud('quote', 'QuoteCrudController');
    Route::crud('category', 'CategoryCrudController');
    Route::crud('achievement-detail', 'AchievementDetailCrudController');
    Route::crud('challenge', 'ChallengeCrudController');
    Route::crud('user-quiz', 'UserQuizCrudController');
    Route::crud('user-question', 'UserQuestionCrudController');
    Route::crud('achievement-type', 'AchievementTypeCrudController');
    Route::crud('billing', 'BillingCrudController');
    Route::crud('book', 'BookCrudController');
    Route::crud('bookcategory', 'BookcategoryCrudController');
    Route::crud('win', 'WinCrudController');
    Route::crud('notification', 'NotificationCrudController');
    Route::crud('log-user', 'LogUserActivityCrudController');
    Route::crud('version', 'VersionCrudController');
    Route::crud('user-notification', 'UserNotificationCrudController');
    Route::crud('achievement-progress', 'AchievementProgressCrudController');
    Route::crud('support', 'SupportCrudController');
    Route::crud('pricing', 'PricingCrudController');
    Route::crud('user-pricing', 'UserPricingCrudController');
    Route::crud('faq', 'FaqCrudController');
    Route::crud('advertisement', 'AdvertisementCrudController');
    Route::crud('news', 'NewsCrudController');
    Route::crud('city', 'CityCrudController');
    Route::crud('coin-cost', 'CoinCostCrudController');
    Route::crud('coin-transaction', 'CoinTransactionCrudController');
    Route::crud('quiz-coin', 'QuizCoinCrudController');
    Route::crud('quiz-setting', 'QuizSettingCrudController');
    Route::crud('bonus', 'BonusCrudController');
    Route::crud('user-specialist', 'UserSpecialistCrudController');
    Route::crud('user-specialist-question', 'UserSpecialistQuestionCrudController');
    Route::crud('category-event', 'CategoryEventCrudController');
    Route::crud('category-event-bonus', 'CategoryEventBonusCrudController');
    Route::crud('user-mission', 'UserMissionCrudController');
    Route::crud('user-mission-question', 'UserMissionQuestionCrudController');
}); // this should be the absolute last line of this file