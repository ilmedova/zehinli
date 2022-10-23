<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\UserQuizRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class UserQuizCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class UserQuizCrudController extends CrudController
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
        CRUD::setModel(\Domain\Users\Models\UserQuiz::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/user-quiz');
        CRUD::setEntityNameStrings('user quiz', 'user quizzes');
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
        CRUD::column('wrong_count');
        CRUD::column('right_count');
    }

    /**
     * Define what happens when the Create operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(UserQuizRequest::class);

        CRUD::field('wrong_count');
        CRUD::field('right_count');
        CRUD::field('user_id');
        CRUD::field('quiz_id');
        CRUD::field('time_spent');
        CRUD::field('max_xp');
        CRUD::field('actual_xp');
        CRUD::addField([   // SelectMultiple = n-n relationship (with pivot table)
            'label'     => "Prize",
            'type'      => 'select',
            'name'      => 'prize_id', // the method that defines the relationship in your Model
            'entity'    => 'prize', // the method that defines the relationship in your Model
            'model'     => "Domain\Prizes\Models\Prize", // foreign key model
            'attribute' => 'title', // foreign key attribute that is shown to user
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
