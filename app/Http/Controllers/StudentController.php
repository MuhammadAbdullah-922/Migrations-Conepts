<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $students=DB::table('students')->get();
       return view('students.index',compact('students'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()

    {
        return view('students.create');
        
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email'
        ]);
        DB::table('students')->insert(['name'=>$request->name
        ,'email'=> $request->email]);
        //
        return redirect()->route('students.index')->with('success');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)

    {
         $student = DB::table('students')->where('id', $id)->first();
        return view('students.edit',compact('student'));

        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(['name'=>'required|string|max:255',
        'email'=>'required|email'
        ]);
        DB::table('students')->where('id',$id)->update([
'name'=>$request->name ,'email'=>$request->email
        ]);
        return redirect()->route('students.index');
        
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::table('students')->where('id',$id)->delete();
        return redirect()->route('students.index');
        //
    }
}
