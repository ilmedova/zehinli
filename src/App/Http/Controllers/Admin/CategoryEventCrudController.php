<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\CategoryEventRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class CategoryEventCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class CategoryEventCrudController extends CrudController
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
        CRUD::setModel(\Domain\Bonuses\Models\CategoryEvent::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/category-event');
        CRUD::setEntityNameStrings('category event', 'category events');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::field('title');
        CRUD::addColumn([
            'label'     => "Category",
            'type'      => 'select',
            'name'      => 'category_id', // the method that defines the relationship in your Model
            'entity'    => 'category', // the method that defines the relationship in your Model
            'model'     => "Domain\Questions\Models\Category", // foreign key model
            'attribute' => 'name', // foreign key attribute that is shown to user
        ]);
        CRUD::column('pass_time');
        CRUD::column('pass_value');
        CRUD::column('specialist');
        CRUD::column('mission');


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
        CRUD::setValidation(CategoryEventRequest::class);

        CRUD::field('title');
        CRUD::addField([
            'label'     => "Category",
            'type'      => 'select',
            'name'      => 'category_id', // the method that defines the relationship in your Model
            'entity'    => 'category', // the method that defines the relationship in your Model
            'model'     => "Domain\Questions\Models\Category", // foreign key model
            'attribute' => 'name', // foreign key attribute that is shown to user
        ]);
        CRUD::addField([   // SelectMultiple = n-n relationship (with pivot table)
            'label' => "Bonuses",
            'type' => 'select_multiple',
            'name' => 'category_bonuses', // the method that defines the relationship in your Model

            // optional
            'entity' => 'category_bonuses', // the method that defines the relationship in your Model
            'model' => "Domain\Bonuses\Models\Bonus", // foreign key model
            'attribute' => 'title', // foreign key attribute that is shown to user
            'pivot' => true, // on create&update, do you need to add/delete pivot table entries?

            // also optional
            'options' => (function ($query) {
                return $query->orderBy('title', 'ASC')->get();
            }), // force the related options to be a custom query, instead of all(); you can use this to filter the results show in the select
        ]);
        CRUD::field('pass_time');
        CRUD::field('pass_value');
        CRUD::field('specialist');
        CRUD::field('mission');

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
