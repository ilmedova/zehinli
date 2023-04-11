<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\QuizRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class QuizCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class QuizCrudController extends CrudController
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
        CRUD::setModel(\Domain\Quizes\Models\Quiz::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/quiz');
        CRUD::setEntityNameStrings('quiz', 'quizzes');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {

        CRUD::column('title');
        CRUD::addColumn([
            'name'  => 'count_applier',
            'label' => 'Ulanyjy arzalary', // Table column heading
            'type'  => 'model_function',
            'function_name' => 'countAppliers', // the method in your Model
         ]);
        CRUD::column('description');
        CRUD::addColumn([
            'name'  => 'image',
            'label' => 'Image',
            'type'  => 'image',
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
        CRUD::setValidation(QuizRequest::class);

        CRUD::addField([  // Select
            'label'     => "Tarif Plany",
            'type'      => 'select',
            'name'      => 'plan_id', // the db column for the foreign key
            'entity'    => 'plan',
            'model'     => "Domain\Pricings\Models\Pricing", // related model
            'attribute' => 'title', // foreign key attribute that is shown to user
            'options'   => (function ($query) {
                return $query->orderBy('title', 'ASC')->get();
            }), //  you can use this to filter the results show in the select
        ]);
        CRUD::addField([
            'name'  => 'image',
            'label' => 'Image',
            'type'  => 'upload',
            'upload' => true,
            'disk'  => 'uploads'
        ]);
        CRUD::addField([
            'name' => 'day',
            'type' => 'number',
            'label' => 'Day'
        ]);
        CRUD::addField([
            'name' => 'title',
            'type' => 'text',
            'label' => 'Title'
        ]);
        CRUD::addField([
            'name' => 'duration_in_minutes',
            'type' => 'number',
            'label' => 'Duration (minutes)'
        ]);
        CRUD::addField([
            'name' => 'price',
            'type' => 'number',
            'label' => 'Price'
        ]);
        CRUD::addField([
            'name'  => 'description',
            'type'  => 'text',
            'label' => 'Description'
        ]);
        CRUD::addField([
            'name'  => 'type',
            'type'  => 'select_from_array',
            'label' => 'Type',
            'options'   => [
                'daily'     => 'daily',
                'weekly'    => 'weekly',
                'monthly'   => 'monthly'
            ]
        ]);
        CRUD::addField([
            'name'  => 'from',
            'type'  => 'date',
            'label' => 'From'
        ]);
        CRUD::addField([
            'name'  => 'to',
            'type'  => 'date',
            'label' => 'To'
        ]);
        CRUD::addField([
            'name'  => 'status',
            'type'  => 'checkbox',
            'label' => 'Status'
        ]);
        CRUD::addField([
            'name'  => 'main_screen',
            'type'  => 'checkbox',
            'label' => 'Main screen'
        ]);
        CRUD::addField([
            'name'  => 'has_started',
            'type'  => 'checkbox',
            'label' => 'Has started'
        ]);
        CRUD::addField([
            'name'  => 'has_ended',
            'type'  => 'checkbox',
            'label' => 'Has ended'
        ]);
        CRUD::addField([
            'name'  => 'can_participate',
            'type'  => 'checkbox',
            'label' => 'Can participate'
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
