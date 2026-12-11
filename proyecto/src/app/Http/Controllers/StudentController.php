<?php
namespace App\Http\Controllers;
use App\Models\Student;
class StudentController extends Controller
{
    //Consulta 1: byId()
    public function byId()
    {
        $students = Student::orderBy('stu_id', 'asc')->get();
        
        return view('students.index', compact('students'));
    }

    //consulta2: byLastName()
    public function byLastName()
    {
        $students = Student::orderBy('stu_lastname', 'asc')
                          ->orderBy('stu_firstname', 'asc')
                          ->get();
        
        return view('students.index', compact('students'));
    }

    //consulta3: startsWith()
    public function startsWith()
    {
        $students = Student::where('stu_lastname', 'LIKE', 'M%')
                          ->orderBy('stu_lastname', 'asc')
                          ->orderBy('stu_firstname', 'asc')
                          ->get();
        
        return view('students.index', compact('students'));
    }

    //consulta4: 
    public function inLastNames()
    {
        $students = Student::whereIn('stu_lastname', ['Gil', 'Molina', 'Ortega'])
                          ->orderBy('stu_lastname', 'asc')
                          ->orderBy('stu_firstname', 'asc')
                          ->get();
        
        return view('students.index', compact('students'));
    }
}