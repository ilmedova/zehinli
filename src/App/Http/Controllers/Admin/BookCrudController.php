<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\BookRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class BookCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class BookCrudController extends CrudController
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
        if(!backpack_user()->hasPermissionTo('books')){
            $this->crud->denyAccess(['delete', 'update']);
        }
        CRUD::setModel(\Domain\Books\Models\Book::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/book');
        CRUD::setEntityNameStrings('book', 'books');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        $this->crud->addColumns([
            [
                'name'  => 'image',
                'label' => 'Image',
                'type'  => 'image',
            ],
            [
                'name'  => 'name',
                'type'  => 'text',
                'label' => 'Name'
            ],
            [
                'name'     => 'file',
                'label'    => 'File',
                'type'     => 'closure',
                'escaped'  => false,
                'function' => function($entry) {
                    return '<a href="/'.$entry->file.'"> Go to book</a>';
                }
            ],
            [
                'name'      => 'bookcategory_id',
                'entity'    => 'bookcategory',
                'type'      => 'select',
                'model'     => 'Domain\Books\Models\Bookcategory',
                'label'     => 'Category',
                'attribute' => 'name'
            ]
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
        CRUD::setValidation(BookRequest::class);

        $this->crud->addFields([
            [
                'name'  => 'name',
                'type'  => 'text',
                'label' => 'Name'
            ],
            [
                'name'  => 'description',
                'type'  => 'textarea',
                'label' => 'Description'
            ],
            [
                'name'      => 'image',
                'label'     => 'Image',
                'type'      => 'upload',
                'upload'    => true,
                'disk'      => 'uploads'
            ],
            [
                'name'      => 'file',
                'label'     => 'File',
                'type'      => 'upload',
                'upload'    => true,
                'disk'      => 'uploads'
            ],
            [
                'name'      => 'bookcategory_id',
                'entity'    => 'bookcategory',
                'type'      => 'select',
                'model'     => 'Domain\Books\Models\Bookcategory',
                'label'     => 'Category',
                'attribute' => 'name'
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
