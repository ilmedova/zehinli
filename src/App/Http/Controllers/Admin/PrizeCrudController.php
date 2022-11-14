<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\PrizeRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class PrizeCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class PrizeCrudController extends CrudController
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
        CRUD::setModel(\Domain\Prizes\Models\Prize::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/prize');
        CRUD::setEntityNameStrings('prize', 'prizes');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::column('quiz_id');
        CRUD::column('title');
        CRUD::field('place');
        CRUD::addColumn([
            'name'  => 'image',
            'label' => 'Image',
            'type'  => 'image',
        ]);
        CRUD::column('amount');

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
        CRUD::setValidation(PrizeRequest::class);

        CRUD::field('quiz_id');
        CRUD::field('title');
        CRUD::addField([
            'name'  => 'image',
            'label' => 'Image',
            'type'  => 'upload',
            'upload' => true,
            'disk'  => 'uploads'
        ]);
        CRUD::field('amount');
        CRUD::field('place');
        CRUD::field('type');
        CRUD::field('main_screen');
        CRUD::addField([
            'name'  => 'is_main',
            'type'  => 'checkbox',
            'label' => 'Is main'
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
