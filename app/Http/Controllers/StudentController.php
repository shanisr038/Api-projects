<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Students;

class StudentController extends Controller
{
    
    public function index(){
        return response()->json(Students::all());
    }

    public function addStudent(Request $request) {

        $request->validate([
            'student_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'class' => 'required|string|max:50'
        ]);

        $student = new Students();
        $student->student_name = $request->student_name;
        $student->father_name = $request->father_name;
        $student->class = $request->class;

        if($student->save()){
            return response()->json(['message' => 'student added']);
        }else{
            return response()->json(['message' => 'student not added']);
        }
    }
    public function updateStudent(Request $request){

        $request->validate([
            'id' => 'required|exists:students,id',
            'student_name' => 'required|string|max:255',
            'father_name' => 'required|string|max:255',
            'class' => 'required|string|max:50'
        ]);

        $student = Students::find($request->id);

        if($student){
            $student->student_name = $request->student_name;
            $student->father_name = $request->father_name;
            $student->class = $request->class;

            if($student->save()){
                return response()->json(['message' => 'student updated']);
            }else{
                return response()->json(['message' => 'student not updated']);
            }
        }else{
            return response()->json(['message' => 'student not found']);
        }
    }
    public function deleteStudent($id){

        $student = Students::find($id);

        if($student){
            if($student->delete()){
                return response()->json(['message' => 'student deleted']);
            } else {
                return response()->json(['message' => 'student not deleted']);
            }
        } else {
            return response()->json(['message' => 'student not found']);
        }
    }
    public function searchStudent($name){

        if(!$name){
            return response()->json(['message' => 'name is required']);
        }

        $student = Students::where('student_name','like','%'.$name.'%')->get();

        if($student->count() > 0){
            return response()->json($student);
        } else {
            return response()->json(['message' => 'student not found']);
        }
    }
}