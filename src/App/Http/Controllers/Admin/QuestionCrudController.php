<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\QuestionRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class QuestionCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class QuestionCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     *
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\Domain\Questions\Models\Question::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/question');
        CRUD::setEntityNameStrings('question', 'questions');

        $this->crud->addButtonFromModelFunction('top', 'import_excell_button', 'import_excell', 'beginning');
        $this->crud->addButtonFromModelFunction('top', 'import_csv_button', 'import_csv', 'beginning');

        $this->crud->addFilter([
            'name'  => 'index',
            'type'  => 'dropdown',
            'label' => 'Index'
        ], [
            1   => 1,
            2   => 2,
            3   => 3,
            4   => 4,
            5   => 5
        ], function ($value) { // if the filter is active
            $this->crud->addClause('where', 'index', $value);
        });
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::column('text');
        CRUD::column('index');
        CRUD::column('type');
        CRUD::column('xp');
        CRUD::addColumn([
            'name'  => 'count_correct_answer',
            'label' => 'Dogry bilnen sany', // Table column heading
            'type'  => 'model_function',
            'function_name' => 'countCorrectAnswer', // the method in your Model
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
        CRUD::setValidation(QuestionRequest::class);

        CRUD::field('text');
        CRUD::addField([
            'name'  => 'index',
            'label' => 'Index',
            'type'  => 'number'
        ]);

        CRUD::addField([
            'name'  => 'category_id',
            'label' => 'Category',
            'type'  => 'number'
        ]);
        CRUD::field('xp');
        CRUD::field('type');
        // CRUD::addField([   // SelectMultiple = n-n relationship (with pivot table)
        //     'label'     => "Category",
        //     'type'      => 'select',
        //     'name'      => 'category_id', // the method that defines the relationship in your Model
        //     'entity'    => 'category', // the method that defines the relationship in your Model
        //     'model'     => "Domain\Questions\Models\Question", // foreign key model
        //     'attribute' => 'name', // foreign key attribute that is shown to user
        // ]);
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
