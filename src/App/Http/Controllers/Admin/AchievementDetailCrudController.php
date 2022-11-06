<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\AchievementDetailRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class AchievementDetailCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class AchievementDetailCrudController extends CrudController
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
        CRUD::setModel(\Assada\Achievements\Model\AchievementDetails::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/achievement-detail');
        CRUD::setEntityNameStrings('achievement', 'achievements');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::column('name');
        CRUD::column('description');
        CRUD::column('points');
        CRUD::column('secret');
        CRUD::column('class_name');
    }

    /**
     * Define what happens when the Create operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(AchievementDetailRequest::class);

        CRUD::field('name');
        CRUD::field('description');
        CRUD::field('points');
        CRUD::field('secret');
        CRUD::field('class_name');
        CRUD::addField([   // SelectMultiple = n-n relationship (with pivot table)
            'label'     => "Achievement Type",
            'type'      => 'select',
            'name'      => 'achivementtype_id', // the method that defines the relationship in your Model
            'entity'    => 'achievementType', // the method that defines the relationship in your Model
            'model'     => "Domain\Achievements\Models\AchievementType", // foreign key model
            'attribute' => 'title', // foreign key attribute that is shown to user
        ]);
        CRUD::addField([
            'name'  => 'image',
            'label' => 'Image',
            'type'  => 'upload',
            'upload' => true,
            'disk'  => 'uploads'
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
