<?php

use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Teachers Routes
|--------------------------------------------------------------------------
|
| Add these routes to your web.php file
|
*/

Route::resource('teachers', TeacherController::class);

/*
| This creates the following routes:
| GET    /teachers              -> index   (teachers.index)
| GET    /teachers/create       -> create  (teachers.create)
| POST   /teachers              -> store   (teachers.store)
| GET    /teachers/{teacher}    -> show    (teachers.show)
| GET    /teachers/{teacher}/edit -> edit  (teachers.edit)
| PUT    /teachers/{teacher}    -> update  (teachers.update)
| DELETE /teachers/{teacher}    -> destroy (teachers.destroy)
*/