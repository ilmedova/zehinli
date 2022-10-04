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
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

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

        CRUD::addField([
            'name'  => 'name',
            'type'  => 'text',
            'label' => 'Name'
        ]);
        CRUD::addField([
            'name'  => 'from',
            'type'  => 'number',
            'label' => 'From'
        ]);
        CRUD::addField([
            'name'  => 'to',
            'type'  => 'number',
            'label' => 'To'
        ]);
        CRUD::addField([
            'name'  => 'index_1',
            'type'  => 'number',
            'label' => 'Index 1'
        ]);
        CRUD::addField([
            'name'  => 'index_2',
            'type'  => 'number',
            'label' => 'Index 2'
        ]);
        CRUD::addField([
            'name'  => 'index_3',
            'type'  => 'number',
            'label' => 'Index 3'
        ]);
        CRUD::addField([
            'name'  => 'index_4',
            'type'  => 'number',
            'label' => 'Index 4'
        ]);
        CRUD::addField([
            'name'  => 'index_5',
            'type'  => 'number',
            'label' => 'Index 5'
        ]);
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
