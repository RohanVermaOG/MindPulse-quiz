<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/',[UserController::class,'welcome']);
Route::get('/user-quiz-list/{id}/{category}',[UserController::class,'userQuizList']);
Route::get('start-quiz/{id}/{name}',[UserController::class,'startQuiz']);

// login signup logout routes for user


Route::get('user-login',function(){
    if(!session()->has('user')){
       return view('user-login');
    }else{
        return redirect('/');
    }
});
Route::get('user-signup',function(){
    if(!session()->has('user')){
       return view('user-signup');
    }else{
        return redirect('/');
    }
});


Route::post('/user-signup',[UserController::class,'userSignup']);
Route::post('/user-login',[UserController::class,'userLogin']);
Route::get('/user-login-quiz',[UserController::class,'userLoginQuiz']);
Route::get('/user-signup-quiz',[UserController::class,'userSignupQuiz']);
Route::get('/user-logout',[UserController::class,'userLogout']);

// email verification route
Route::get('verify-user/{email}',[UserController::class,'verifyUser']);
Route::view('user-forgot-password','user-forgot-password');
Route::post('user-forgot-password',[UserController::class,'userForgotPassword']);
Route::get('user-forgot-password/{email}',[UserController::class,'userResetForgotPassword']);
Route::post('user-set-forgot-password',[UserController::class,'userSetForgotPassword']);


// quiz related routes for user
Route::get('search-quiz',[UserController::class,'searchQuiz']);

// middleware for checking user authentication

Route::middleware('CheckUserAuth')->group(function(){
    Route::get('/user-details',[UserController::class,'userDetails']);
    Route::get('/mcq/{id}/{name}',[UserController::class,'mcq']);
    Route::post('/submit-next/{id}',[UserController::class,'submitAndNext']);
    
});

// Admin Login

Route::view('/admin-login','adminLogin');
Route::post('/admin-login', [AdminController::class, 'AdminLogin']);

Route::view('/admin-login','adminLogin');
Route::post('/admin-login', [AdminController::class, 'AdminLogin']);

// middleware for checking admin authentication ---> (token)
Route::middleware('CheckAdminAuth')->group(function(){
   Route::get('/admin-dashboard',[AdminController::class, 'AdminDashboard']);
   Route::get('/user-suggest',[UserController::class,'userSuggestion']);
   Route::get('/admin-categories',[AdminController::class, 'AdminCategories']);
   Route::get('/add-category',[AdminController::class, 'addCategory']);
   Route::get('/category/delete/{id}',[AdminController::class, 'deleteCategory']);
   Route::get('/show-quiz/{id}/{quizName}',[AdminController::class, 'showQuiz']);
   Route::get('/show-quiz/{id}',[AdminController::class, 'showQuizButton']);
   Route::get('/quiz-list/{id}/{category}',[AdminController::class, 'quizList']);
   Route::get('/add-quiz',[AdminController::class, 'addQuiz']);
   Route::post('/add-mcq',[AdminController::class, 'addMCQs']);
   Route::get('/end-quiz',[AdminController::class, 'endQuiz']);
   Route::get('/logout',[AdminController::class, 'logout']);
});

// certificate

Route::get('categories-list',[UserController::class,'categories']);
Route::get('certificate',[UserController::class,'certificate']);
Route::get('download-certificate',[UserController::class,'downloadCertificate']);