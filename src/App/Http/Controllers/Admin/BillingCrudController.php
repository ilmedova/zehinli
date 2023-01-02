<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\BillingRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class BillingCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class BillingCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CloneOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     *
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\Domain\Billings\Models\Billing::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/billing');
        CRUD::setEntityNameStrings('billing', 'billings');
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
        CRUD::column('quiz_id');
        CRUD::column('is_paid');
        CRUD::column('amount');
        CRUD::column('orderNumber');
    }

    /**
     * Define what happens when the Create operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(BillingRequest::class);
        CRUD::addField([   // SelectMultiple = n-n relationship (with pivot table)
            'label'     => "User",
            'type'      => 'select2',
            'name'      => 'user_id', // the method that defines the relationship in your Model
            'entity'    => 'user', // the method that defines the relationship in your Model
            'model'     => "Domain\Users\Models\User", // foreign key model
            'attribute' => 'phone', // foreign key attribute that is shown to user
        ]);
        CRUD::field('quiz_id');
        CRUD::field('orderNumber');
        CRUD::field('is_paid');
        CRUD::field('amount');
        CRUD::field('form_url');
        CRUD::field('error_code');
        CRUD::field('error_message');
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
