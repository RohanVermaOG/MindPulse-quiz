<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Session;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Mcq;
use App\Models\Quiz;
use App\Models\Suggest;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function AdminLogin(Request $req)
    {
       $validate = $req->validate([
            'name' => 'required',
            'password' => 'required'
        ]);
        // compares (database.name == req.name)
        $admin = Admin::where('name', $req->name)->first();
        if (!$admin) {
            return back()->with('message','Admin not found');
            }
         if($req->password !== $admin->password){
                 return back()->with('message','Admin not found');
            }
            // should be stored only id ($admin->id)
        Session::put('token', $admin);
        // call to dashboard route
        return redirect('admin-dashboard');
        }

    function AdminDashboard(){
        // $data stores the (object{token}) value
     $data = Session::get('token');
     // firstly arrange in desc and then get()
    $users = User::orderBy('id','desc')->paginate(10);

    
     return view('adminDashboard', ["name" => $data['name'], "users" => $users]);
   }

   function AdminCategories(){
    $data = Session::get('token');
    $fetchCategories = Category::orderBy('id','desc')->paginate(10);
    return view('adminCategories', ["name" => $data['name'], "categories" => $fetchCategories]);
   }

   function addCategory(Request $req){
    $data = Session::get('token');
    $validate = $req->validate([
        'categoryName' => 'required|min:2|unique:categories,name'
    ]);
    $category = new Category;
    $category->name = $req->categoryName;
    $category->creator = $data['name'];
    $category->save();
    Session::flash('success', 'Category added successfully');
    return redirect('admin-categories');
   }

   function deleteCategory($id){
    Category::find($id)->delete();
    Session::flash('success', 'Category deleted successfully');
    return redirect('admin-categories');
   }

   function quizList($id,$category){
        $admin = Session::get('token');
        $quizData=Quiz::where('category_id',$id)->get();
           return view('quizList',["name"=>$admin['name'],"quizData"=>$quizData,'category'=>$category]);

   }

   function showQuiz($id,$quizName){
    $token = Session::get('token'); 
    // comparing id and get() based on id
    $mcqs = Mcq::where('quiz_id', $id)->get();
    return view('showQuiz', ['mcqs' => $mcqs, "name" => $token['name'], "quizName" => $quizName]);
   }
    

    function showQuizButton($id){
$token = Session::get('token'); 
    // comparing id and get() based on id
    $mcqs = Mcq::where('quiz_id', $id)->get();
    return view('showQuiz-button', ['mcqs' => $mcqs, "name" => $token['name']]);
    }


    function addQuiz(){
     $data = Session::get('token');
     // fetches on first render when /add-quiz is fetched and $categories is being sent to addQuiz.blade (only one line) and accessed there and on the other hand when user send data from input fields the complete function runs according to conditions
     $categories = Category::all();
     $totalMCQs = 0;
    $quizName = request('quizname');
    $categoryId = request('category_id');
        if($quizName && $categoryId && !Session::has('quizDetails')){
            $quiz = new Quiz;
            $quiz->name = $quizName;
            $quiz->category_id = $categoryId;
            $quiz->save();
            Session::put('quizDetails', $quiz);

            Session::flash('success', 'Quiz added successfully');
            return redirect('/add-quiz');
        }else{
            $quiz = Session::get('quizDetails');
            // storing count of total items or questions with same id's
            $totalMCQs = $quiz ? Mcq::where('quiz_id',$quiz['id'])->count() : 0;
     }
   return view('addQuiz', ['categories' => $categories, "name" => $data['name'], "totalMCQs" => $totalMCQs]);
    }


    function addMCQs(Request $request){
       
        $request->validate([
            "question"=>"required | min:5",
            "a"=>"required ",
            "b"=>"required",
            "d"=>"required",
            "c"=>"required",
            "correct_ans"=>"required",
        ]);
        $mcq= new Mcq();
        $quiz= Session::get('quizDetails');
        $admin= Session::get('token');
        $mcq->question= $request->question;
        $mcq->a= $request->a;
        $mcq->b= $request->b;
        $mcq->c= $request->c;
        $mcq->d= $request->d;
        $mcq->correct_ans= $request->correct_ans;
        $mcq->admin_id= $admin['id'];
        $mcq->quiz_id= $quiz['id'];
        $mcq->category_id= $quiz['category_id'];
        $mcq->save();
           if($request->submit=="add-more"){
            return redirect(url()->previous());
           }else{
            Session::forget('quizDetails');
            return redirect("/admin-categories");
           }
    }

     function endQuiz(){
    Session::forget('quizDetails');
    return redirect("/admin-categories");
     }

    function logout(){
     Session::forget('token');
     return redirect('/admin-login');
    }


    
}