<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/', function () {
    return view('welcome');

});

Route::get('/Register',[StudentController::class,'create'])->name('register');
Route::post('/Register',[StudentController::class,'store'])->name('register.submit');


Route::get('/login',[StudentController::class,'login'])->name('login');
Route::post('/login',[StudentController::class,'loginPage'])->name('login.submit');

Route::middleware('auth:student')->group(function () {
           Route::get('/AdminDashboard',function(){
            return view('Auth.dashboard');
           })->name('admin');

           Route::get('/UserDashboard',function(){
            return view('User.dashboard');
           })->name('user');
           Route::get('/logout',[StudentController::class,'logout'])->name('logout');



           Route::get('/technologyList',[StudentController::class,'technologyList'])->name('technologyList');
           Route::get('/technology',[StudentController::class,'technology'])->name('technology');
           Route::post('/technology',[StudentController::class,'technologyPost'])->name('technology.submit');


           Route::get('/questionList',[StudentController::class,'questionList'])->name('questionList');
           Route::get('/question',[StudentController::class,'question'])->name('question');
           Route::post('/question',[StudentController::class,'questionPost'])->name('question.submit');


           Route::get('/answerList',[StudentController::class,'answerList'])->name('answerList');
           Route::get('/answer',[StudentController::class,'answer'])->name('answer');
           Route::post('/answer',[StudentController::class,'answerPost'])->name('answer.submit');
            Route::put('/Questionstatus/{id}',[StudentController::class,'Questionstatus'])->name('Questionstatus');



          Route::get('/testList',[StudentController::class,'testList'])->name('testList');
          Route::get('/addTest',[StudentController::class,'addTest'])->name('addTest');
          Route::get('/get-questions/{technology_id}',[StudentController::class,'getQuestions']);
          Route::post('/addTest', [StudentController::class, 'postTest'])->name('addTest.submit');
          Route::put('/Teststatus/{testid}',[StudentController::class,'testStatus']);


          Route::get('/tests', [StudentController::class, 'showTests'])->name('test.list');
          Route::get('/take-test/{id}', [StudentController::class, 'takeTest'])->name('test.take');
          Route::post('/take-test', [StudentController::class, 'submitTest'])->name('test.submit');

          Route::get('/testResult', [StudentController::class, 'showTestResult'])->name('test.result');


});
