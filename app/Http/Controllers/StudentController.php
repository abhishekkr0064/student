<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::orderBy('id', 'desc')->get();
        return view('Students.index', ['students' => $students]);
    }
    public function create()
    {
        return view('Students.create');
    }
    public function store(Request $request)
    {
      $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'fee' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'address' => 'required|string|max:500',
            'course' => 'required|in:BCA,MCA,BBA,MBA,B-TECH,HOTEL MANAGEMENT',
            'status' => 'required|in:Active,Inactive',
        ]);

        if ($validator->fails()) {
            return redirect(route('Students.create'))->withErrors($validator)->withInput();
        }

        $students = new Student();
        $students->name = $request->name;
        $students->fee = $request->fee;
        $students->address = $request->address;
        $students->course = $request->course;
        $students->status = $request->status;
        $students->save();

        if($request->hasFile('image')){
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = time().'.'.$extension;
            $file->move('uploads/images/',$filename);
            $students->image = $filename;
            $students->save();
        }

        return redirect()->route('Students.index')->with('success', 'Student created successfully.');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('Students.edit',['student'=>$student]);
    }
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $old_image = $student->image;
       $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'fee' =>'required|numeric',
            'image'=>'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'address'=>'required|string|max:500',
            'course' =>'required|in:BCA,MCA,BBA,MBA,B-TECH,HOTEL MANAGEMENT',
            'status'=>'required|in:Active,Inactive'
       ]);
       if($validator->fails())
       {
         return redirect()->back()->withErrors($validator)->withInput();
       }
       $student->name = $request->name;
       $student->fee = $request->fee;
       $student->address = $request->address;
       $student->course = $request->course;
       $student->status = $request->status;
       $student->save();

       if($request->hasFile('image'))
       {
            if($old_image != null && file_exists(public_path('uploads/images/'.$old_image)))
            {
                unlink(public_path('uploads/images/'.$old_image));
            }
            $file = $request->file('image');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/images'),$filename);
            $student->image = $filename;
            $student->save();
       }
        return redirect(route( 'Students.index'))->with('success', 'Student Updated successfully...');
    }
   public function destroy($id)
   {
    $student = Student::FindOrFail($id);
    if($student->image != null && file_exists(public_path('uploads/images/'.$student->image)))
    {
        unlink(public_path('Uploads/images/'.$student->image));
    }
    $student->delete();
    return redirect()->back()->with('success','Student Deleted Successfully...');
   }
    public function search(Request $request)
    {
          $search = $request->input('search');
          $students = Student::where('name', 'LIKE', '%' . $search . '%')
                             ->orWhere('course', 'LIKE', '%' . $search . '%')
                             ->orWhere('address', 'LIKE', '%' . $search . '%')
                             ->orderBy('id', 'desc')
                             ->get();
          return view('Students.index', ['students' => $students]);
    }
}

    
