<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\LeagueRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class LeagueCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class LeagueCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     *
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\Domain\Leagues\Models\League::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/league');
        CRUD::setEntityNameStrings('league', 'leagues');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {

        CRUD::column('name');
        CRUD::column('from');
        CRUD::column('to');
        CRUD::column('index_1');
        CRUD::column('index_2');
        CRUD::column('index_3');
        CRUD::column('index_4');
        CRUD::column('index_5');
        CRUD::column('default');
        CRUD::addColumn([
            'name'  => 'users',
            'label' => 'Users of league',
            'type'  => 'closure',
            'function' => function($entry) {
                return count($entry->users);
            }
        ]);
    }

    /**
     * Define what happens when the Create operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(LeagueRequest::class);

        CRUD::field('name');
        CRUD::field('from');
        CRUD::field('to');
        CRUD::field('index_1');
        CRUD::field('index_2');
        CRUD::field('index_3');
        CRUD::field('index_4');
        CRUD::field('index_5');
        CRUD::field('default');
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
