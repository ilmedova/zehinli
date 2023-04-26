<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\BonusRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class BonusCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class BonusCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     *
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\Domain\Bonuses\Models\Bonus::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/bonus');
        CRUD::setEntityNameStrings('bonus', 'bonuses');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::column('title');
        CRUD::addColumn([
            'name'  => 'bonus_type',
            'label' => 'Bonus type',
            'type'  => 'enum',
            // optional, specify the enum options with custom display values
            'options' => [
                'xp' => 'XP',
                'coin' => 'COIN',
                'rocket' => 'ROCKET',
                'bomba' => 'BOMBA',
                '5050' => '5050',
                'audience_help'=>'Zalyn komegi'
            ]
        ]);
        CRUD::column('bonus_type_value');
        CRUD::column('user_bonus_type');
        


        /**
         * Columns can be defined using the fluent syntax or array syntax:
         * - CRUD::column('price')->type('number');
         * - CRUD::addColumn(['name' => 'price', 'type' => 'number']);
         */
    }

    /**
     * Define what happens when the Create operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(BonusRequest::class);

        CRUD::addField('title');
        CRUD::addField([
            'name'  => 'bonus_type',
            'label' => 'User bonus',
            'type'  => 'enum',
            // optional, specify the enum options with custom display values
            'options' => [
                'xp' => 'XP',
                'coin' => 'COIN',
                'rocket' => 'ROCKET',
                'bomba' => 'BOMBA',
                '5050' => '5050',
                'audience_help'=>'Zalyn komegi',
                'jocker'=>'JOKER'
            ]
        ]);
        CRUD::field('bonus_type_value');
        CRUD::addField([
            'name'  => 'user_bonus_type',
            'label' => 'User bonus field',
            'type'  => 'enum',
            // optional, specify the enum options with custom display values
            'options' => [
                'total_xp' => 'XP',
                'coins' => 'COIN',
                'rocket_count' => 'ROCKET',
                'bomba_count' => 'BOMBA',
                '5050_count' => '5050',
                'audience_help'=>'Zalyn komegi',
                'jocker_count'=> 'JOCKER'
            ]
        ]);




        /**
         * Fields can be defined using the fluent syntax or array syntax:
         * - CRUD::field('price')->type('number');
         * - CRUD::addField(['name' => 'price', 'type' => 'number']));
         */
    }

    /**
     * Define what happens when the Update operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-update
     * @return void
     */
    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }
}
