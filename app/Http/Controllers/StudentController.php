<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Models\Technology;
use App\Models\Question;

use App\Models\Answer;
use App\Models\TakeAnswer;
use App\Models\Test;

use Illuminate\Support\Facades\Log;
use App\Models\TestResponse;

class StudentController extends Controller
{
    public function login(){
        return view('Auth.login');
    }

    public function loginPage(Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

         if (Auth::guard('student')->attempt(['email' => $request->email, 'password' => $request->password])) {

            $user = Auth::guard('student')->user();
            // dd($user);
            if($user->role_id==1){
                return redirect()->route('admin')->with('success','Admin Login SuccessFul !');
            }elseif($user->role_id==2){
                return redirect()->route('user')->with('success','User Login SuccessFul !');
            }
        } else {
            return back()->withErrors(['email' => 'Invalid credentials']);
        }
    }

    public function logout()
    {
        Auth::guard('student')->logout();
        return redirect()->route('login')->with('success', 'User logout successfully!');
    }

public function technologyList(){
    $technology=Technology::all();
    return view('Auth.technology.listTechnology',compact('technology'));
}

public function technology(){
    return view('Auth.technology.addTecnology');
}
public function technologyPost(Request $request){
     $request->validate([
        'technology_name'=>'required',
        'type'=>'required',
     ]);
    //  dd($request->all());

     Technology::create([
        'technology_name'=>$request->technology_name,
        'type'=>$request->type,
     ]);

     return redirect()->back()->with('success','Tecnology Added SuccessFully! ');
}

   public function questionList(){

     $questions=Question::all();

    return view('Auth.question.list',compact('questions'));
    }

   public function question(){
    $technology=Technology::all();
          return view('Auth.question.addquestion',compact('technology'));
   }

  public function questionPost(Request $request)
{
    $request->validate([
        'question' => 'required',
        'summary' => 'required',
        'tech_id' => 'required|exists:technologies,id',
        'image' => 'nullable|image|max:2048|mimes:jpeg,png,jpg',
        'level' => 'required',
        'status' => 'required',
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $originalImage = $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('images'), $originalImage);
        $imagePath = 'images/' . $originalImage;
    }

    Question::create([
        'question' => $request->question,
        'summary' => $request->summary,
        'tech_id' => $request->tech_id,
        'level' => $request->level,
        'status' => $request->status,
        'image' => $imagePath, // will be null if no image uploaded
    ]);

    return redirect()->back()->with('success', 'Question added successfully!');
}

   public function answerList(){
    $answer=Answer::all();
        return view('Auth.answer.list',compact('answer'));
   }

   public function answer(){
           $question=Question::all();
        return view('Auth.answer.addanswer',compact('question'));
   }

   public function answerPost( Request $request){
            $request->validate([
                'question_id',
                'answer',
                'correct'
            ]);
            Answer::create([
                'question_id'=>$request->question_id,
                'answer'=>$request->answer,
                'correct'=>$request->correct
            ]);
            return redirect()->back()->with('success','Questions Answer Added SuccessFully! ');
   }


   public function Questionstatus(Request $request, $id)
   {
       $question = Question::findOrFail($id);
       $question->status = $request->status;
       $question->save();

       return response()->json(['message' => 'Status Updated Successfully!']);
   }


   public function testList(){

    $tests=Test::with('questions','technology')->get();
    // dd($tests);
         return view('Auth.Onlinetest.testList',compact('tests'));
   }

   public function testStatus(Request $request, $testid)
   {
       $test = Test::findOrFail($testid);
       $test->status = $request->status;
       $test->save();

       return response()->json(['message' => 'Status Updated Successfully!']);
   }



   public function addTest(){
    $technologies=Technology::all();
         return view('Auth.Onlinetest.addTest',compact('technologies'));
   }
// to get dynamic Questions from each technology
   public function getQuestions($technology_id )
   {
       $questions = Question::where('tech_id', $technology_id)->select('id', 'question')->get();

       return response()->json($questions);
   }

   public function postTest(Request $request){
            $request->validate([
                'technology_id'=>'required|exists:technologies,id',
                'questions' => 'required|array|min:1',
                'questions.*' => 'exists:questions,id',
            ]);
            // dd("Hii");
            $test= new Test();
            $test->technology_id=$request->technology_id;

            $test->save();
           $test->questions()->attach($request->questions);

            return redirect()->back()->with('success', 'Test created successfully!');

   }





   public function showTests()
{
    $userId = auth('student')->id();

    // Get all active tests
    $tests = Test::where('status', 1)->with('technology')->get();

    // Get IDs of tests already taken by the user
    $takenTestIds = TestResponse::where('candidate_id', $userId)->pluck('test_id')->toArray();

    return view('Test.list', compact('tests', 'takenTestIds'));
}


    public function takeTest($id)
    {

       $test = Test::findOrFail($id);
       $questions = $test->questions()->with('answers')->inRandomOrder()->get();

       foreach ($questions as $question) {
        $question->image_exists = $question->image && file_exists(public_path($question->image));
         }

       return view('Test.test', compact('questions', 'test'));
   }



public function submitTest(Request $request)
{
    $candidateId = auth('student')->id();

    $submittedAnswers = $request->input('answers', []);
    $testId = $request->input('test_id');

    if (!$testId) {
        return response()->json(['message' => 'Test ID is missing.'], 400);
    }

    $questionIds = array_keys($submittedAnswers);
    $questions = Question::with('answers')->whereIn('id', $questionIds)->get();

    $correct = $incorrect = $attempted = 0;

    foreach ($questions as $question) {
        $selectedAnswerId = $submittedAnswers[$question->id] ?? null;
        $correctAnswerId = $question->answers->firstWhere('correct', 1)?->id;

        if ($selectedAnswerId) {
            $attempted++;
            TakeAnswer::create([
                'candidate_id' => $candidateId,
                'question_id' => $question->id,
                'ques_ans_id' => $selectedAnswerId,
            ]);

            if ($selectedAnswerId == $correctAnswerId) {
                $correct++;
            } else {
                $incorrect++;
            }
        }
    }

    $totalQuestions = Test::withCount('questions')->findOrFail($testId)->questions_count;
    $unattempted = $totalQuestions - $attempted;

    TestResponse::create([
        'candidate_id' => $candidateId,
        'test_id' => $testId,
        'total_questions' => $totalQuestions,
        'attempted_questions' => $attempted,
        'unattempted_questions' => $unattempted,
        'correct_answers' => $correct,
        'incorrect_answers' => $incorrect,
    ]);

    return response()->json([
        'total' => $totalQuestions,
        'correct' => $correct,
        'incorrect' => $incorrect,
        'unattempted' => $unattempted,
    ]);
}

public function showTestResult(){
    $candidateId=auth('student')->id();
    $response=TestResponse::with('test')->where('candidate_id',$candidateId)->get();
    if(!$response){
          return view('Test.testResult')->with('response', true);
    }
     return view('Test.testResult',compact('response'));
}















    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('User.register');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $request->validate([
        'name'=>'required',
        'gender'=>'required',
        'experience'=>'required',
        'skill'=>'required',
        'status'=>'required',
        'profile'=>'required|image|max:2048|mimes:jpeg,png,jpg',
        'mobile'=>'required|digits:10',
        'email'=>'required|email|unique:students',
        'password'=>'required',
        'note'=>'required',

       ]);

       if($request->file('profile')){
        $originalImage=$request->file('profile')->getClientOriginalName();
       $a= $request->file('profile')->move(public_path('profile'),$originalImage);

       }

       Student::create([
        'name'=>$request->name,
        'gender'=>$request->gender,
        'experience'=>$request->experience,
        'skill'=>$request->skill,
        'status'=>$request->status,
        'mobile'=>$request->mobile,
        'email'=>$request->email,
        'password'=>$request->password,
        'profile'=>'profile'.$request->profile,
        'note'=>$request->note,
       ]);
       return redirect()->back()->with('success','User Registration SuccessFully! ');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        //
    }
}
