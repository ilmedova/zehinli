<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\UserPricingRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class UserPricingCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class UserPricingCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     *
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\Domain\Users\Models\UserPricing::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/user-pricing');
        CRUD::setEntityNameStrings('user pricing', 'user pricings');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::addColumn([   // SelectMultiple = n-n relationship (with pivot table)
            'label'     => "User",
            'type'      => 'select',
            'name'      => 'user_id', // the method that defines the relationship in your Model
            'entity'    => 'user', // the method that defines the relationship in your Model
            'model'     => "Domain\Users\Models\User", // foreign key model
            'attribute' => 'phone', // foreign key attribute that is shown to user
            'prefix'    => '+9936'
        ]);
        CRUD::addColumn([   // SelectMultiple = n-n relationship (with pivot table)
            'label'     => "Price plan",
            'type'      => 'select',
            'name'      => 'pricing_id', // the method that defines the relationship in your Model
            'entity'    => 'price', // the method that defines the relationship in your Model
            'model'     => "Domain\Pricings\Models\Pricing", // foreign key model
            'attribute' => 'title',
        ]);
        CRUD::column('pricing_id');
        CRUD::column('start_date');
        CRUD::column('end_date');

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
        CRUD::setValidation(UserPricingRequest::class);
        CRUD::addField([   // SelectMultiple = n-n relationship (with pivot table)
            'label'     => "User",
            'type'      => 'select2',
            'name'      => 'user_id', // the method that defines the relationship in your Model
            'entity'    => 'user', // the method that defines the relationship in your Model
            'model'     => "Domain\Users\Models\User", // foreign key model
            'attribute' => 'phone', // foreign key attribute that is shown to user
        ]);
        CRUD::addField([   // SelectMultiple = n-n relationship (with pivot table)
            'label'     => "Price plan",
            'type'      => 'select2',
            'name'      => 'pricing_id', // the method that defines the relationship in your Model
            'entity'    => 'price', // the method that defines the relationship in your Model
            'model'     => "Domain\Pricings\Models\Pricing", // foreign key model
            'attribute' => 'title', // foreign key attribute that is shown to user
        ]);
        CRUD::field('start_date');
        CRUD::field('end_date');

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
