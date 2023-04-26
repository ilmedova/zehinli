<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\CategoryEventBonusRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class CategoryEventBonusCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class CategoryEventBonusCrudController extends CrudController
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
        CRUD::setModel(\Domain\Bonuses\Models\CategoryEventBonus::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/category-event-bonus');
        CRUD::setEntityNameStrings('category event bonus', 'category event bonuses');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {

        CRUD::addColumn([
            'label'     => "Bonus",
            'type'      => 'select',
            'name'      => 'bonus_id', // the method that defines the relationship in your Model
            'entity'    => 'bonus', // the method that defines the relationship in your Model
            'model'     => "Domain\Bonuses\Models\Bonus", // foreign key model
            'attribute' => 'title', // foreign key attribute that is shown to user
        ]);
        CRUD::addColumn([
            // any type of relationship
            'name'         => 'category_event', // name of relationship method in the model
            'type'         => 'relationship',
            'label'        => 'CategoryEvent',
            'attribute'    => 'title',
            // OPTIONAL
             'entity'    => 'category_event', // the method that defines the relationship in your Model
             'model'     => Domain\Bonuses\Models\CategoryEvent::class, // foreign key model
        ]);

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
        CRUD::setValidation(CategoryEventBonusRequest::class);

        CRUD::addField([
            'label'     => "CategoryEvent",
            'type'      => 'select',
            'name'      => 'category_event_id', // the method that defines the relationship in your Model
            'entity'    => 'category_event', // the method that defines the relationship in your Model
            'model'     => "Domain\Bonuses\Models\CategoryEvent", // foreign key model
            'attribute' => 'title', // foreign key attribute that is shown to user
        ]);
        CRUD::addField([
            'label'     => "Bonus",
            'type'      => 'select',
            'name'      => 'bonus_id', // the method that defines the relationship in your Model
            'entity'    => 'bonus', // the method that defines the relationship in your Model
            'model'     => "Domain\Bonuses\Models\Bonus", // foreign key model
            'attribute' => 'title', // foreign key attribute that is shown to user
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
