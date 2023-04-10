<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\ChallengeRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class ChallengeCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class ChallengeCrudController extends CrudController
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
        CRUD::setModel(\Domain\Challenges\Models\Challenge::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/challenge');
        CRUD::setEntityNameStrings('challenge', 'challenges');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::column('deadline');
        CRUD::column('title');
        CRUD::column('points');
        CRUD::column('status');
        CRUD::column('main_screen');
    }

    /**
     * Define what happens when the Create operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(ChallengeRequest::class);

        CRUD::field('title');
        CRUD::field('text');
        CRUD::field('points');
        CRUD::field('status');
        CRUD::field('main_screen');
        CRUD::addField([
            'name'  => 'icon',
            'label' => 'Icon',
            'type'  => 'upload',
            'upload' => true,
            'disk'  => 'uploads'
        ]);
        CRUD::addField([   // DateTime
            'name'  => 'deadline',
            'label' => 'Deadline task',
            'type'  => 'datetime'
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
