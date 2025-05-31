<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentTemplateExport;
use App\Imports\StudentsImport;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Student::query();
        
        // Handle search independently
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            });
        }
        
        // Handle filters independently
        if ($request->filled('course')) {
            $query->where('course', $request->course);
        }

        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        if ($request->filled('section')) {
            $query->where('section', $request->section);
        }
        
        $students = $query->paginate(10)->withQueryString();
        
        // Get unique values for filters
        $courses = Student::distinct()->pluck('course')->sort();
        $years = Student::distinct()->pluck('year')->sort();
        $sections = Student::distinct()->pluck('section')->sort();

        return view('students.index', compact('students', 'courses', 'years', 'sections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // Check for duplicate student ID
            if (Student::where('student_id', $request->student_id)->exists()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'A student with this ID already exists.'
                ], 422);
            }

            // Check for duplicate email
            if (Student::where('email', $request->email)->exists()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'A student with this email already exists.'
                ], 422);
            }

            // Check for duplicate name combination
            $existingStudent = Student::where('first_name', $request->first_name)
                ->where('last_name', $request->last_name)
                ->first();

            if ($existingStudent) {
                return response()->json([
                    'status' => 'duplicate_name',
                    'message' => "A student with the name <strong>{$request->first_name} {$request->last_name}</strong> already exists. Do you want to proceed anyway?",
                    'student' => $existingStudent
                ]);
            }

            $validated = $request->validate([
                'student_id' => 'required|regex:/^\d{2}-\d{4,6}$/|unique:students',
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|unique:students',
                'course' => 'required|string|in:' . implode(',', [
                    'BS-AGRO', // Bachelor of Science major in Agronomy
                    'BS-ANSCI', // Bachelor of Science major in Animal Science
                    'BS-HORTI', // Bachelor of Science major in Horticulture
                    'BS-SOIL', // Bachelor of Science major in Soil Science
                    'BS-ENVSCI', // Bachelor of Science in Environmental Science
                    'BS-FORESTRY', // Bachelor of Science in Forestry
                    'BS-AGRIBUS', // Bachelor of Science in Agribusiness
                    'BA-COMM', // Bachelor of Arts in Communication
                    'BA-ENG', // Bachelor of Arts in English
                    'BA-ELS', // Bachelor of Arts in English Language Studies
                    'BS-BIO', // Bachelor of Science in Biology
                    'BS-MATH', // Bachelor of Science in Mathematics
                    'BS-CHEM', // Bachelor of Science in Chemistry
                    'DPA', // Doctor of Public Administration
                    'MBA', // Master in Business Administration
                    'MPA', // Master in Public Administration
                    'BS-MGMTACCT', // Bachelor of Science in Management Accounting
                    'BS-ENTREP', // Bachelor of Science in Entrepreneurship
                    'BS-ACCT', // Bachelor of Science in Accountancy
                    'BS-HM', // Bachelor of Science in Hospitality Management
                    'BS-TOUR', // Bachelor of Science in Tourism Management
                    'BS-CRIM', // Bachelor of Science in Criminology
                    'BS-LEA', // Bachelor of Science in Law Enforcement Administration
                    'BSIT', // Bachelor of Science in Information Technology
                    'BSIS', // Bachelor of Science in Information Systems
                    'BSCS', // Bachelor of Science in Computer Science
                    'BLIS', // Bachelor of Library Information Science
                    'MIT', // Master in Information Technology
                    'BSE-ENG', // Bachelor of Secondary Education Major in English
                    'BSE-FIL', // Bachelor of Secondary Education Major in Filipino
                    'BSE-MATH', // Bachelor of Secondary Education Major in Mathematics
                    'BSE-SS', // Bachelor of Secondary Education Major in Social Science
                    'BPE', // Bachelor of Physical Education
                    'BTLE-HE', // Bachelor of Technology & Livelihood Education Major in Home Economics
                    'BTLE-ICT', // Bachelor of Technology & Livelihood Education Major in ICT
                    'BTLE-AFA', // Bachelor of Technology & Livelihood Education Major in Agri-Fishery Arts
                    'BTLE-IA', // Bachelor of Technology & Livelihood Education Major in Industrial Arts
                    'BEED', // Bachelor of Elementary Education
                    'BECED', // Bachelor of Early Childhood Education
                    'BS-AE', // Bachelor of Science in Agricultural Engineering
                    'BS-CE', // Bachelor of Science in Civil Engineering
                    'MSAE-SWRM', // Master of Science in Agricultural Engineering major in Soil and Water Resource Management
                    'MSAE-AM', // Master of Science in Agricultural Engineering major in Agricultural Machinery
                    'MD', // Doctor of Medicine
                    'BSN', // Bachelor of Science in Nursing
                    'BS-FAS', // Bachelor of Science in Fisheries and Aquatic Sciences
                    'DVM', // Doctor of Veterinary Medicine
                    'BS-AH' // Bachelor of Science in Animal Husbandry
                ]),
                'year' => 'required|integer|min:1|max:10',
                'section' => 'required|integer|min:1|max:10',
            ], [
                'student_id.required' => 'Student ID is required.',
                'student_id.regex' => 'Student ID must be in the format YY-XXXX to YY-XXXXXX (e.g., 22-1234, 22-123456).',
                'student_id.unique' => 'This Student ID is already registered in the system.',
                'first_name.required' => 'First name is required.',
                'first_name.max' => 'First name cannot exceed 255 characters.',
                'last_name.required' => 'Last name is required.',
                'last_name.max' => 'Last name cannot exceed 255 characters.',
                'email.required' => 'Email address is required.',
                'email.email' => 'Please enter a valid email address.',
                'email.unique' => 'This email address is already registered in the system.',
                'course.required' => 'Please select a course.',
                'course.in' => 'Please select a valid course from the list.',
                'year.required' => 'Year level is required.',
                'year.integer' => 'Year level must be a whole number.',
                'year.min' => 'Year level must be at least 1.',
                'year.max' => 'Year level cannot be greater than 10.',
                'section.required' => 'Section number is required.',
                'section.integer' => 'Section number must be a whole number.',
                'section.min' => 'Section number must be at least 1.',
                'section.max' => 'Section number cannot be greater than 10.'
            ]);

            // Generate QR code in SVG format
            $qrCode = QrCode::format('svg')
                ->size(300)
                ->generate($validated['student_id']);

            // Create student with QR code
            $student = Student::create([
                'student_id' => $validated['student_id'],
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'course' => $validated['course'],
                'year' => $validated['year'],
                'section' => $validated['section'],
                'qr_code' => $qrCode
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Student registered successfully.',
                'redirect' => route('students.index')
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while registering the student. Please try again.'
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_id' => 'required|unique:students,student_id,' . $student->id,
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'course' => 'required|string|in:' . implode(',', [
                'BS-AGRO', // Bachelor of Science major in Agronomy
                'BS-ANSCI', // Bachelor of Science major in Animal Science
                'BS-HORTI', // Bachelor of Science major in Horticulture
                'BS-SOIL', // Bachelor of Science major in Soil Science
                'BS-ENVSCI', // Bachelor of Science in Environmental Science
                'BS-FORESTRY', // Bachelor of Science in Forestry
                'BS-AGRIBUS', // Bachelor of Science in Agribusiness
                'BA-COMM', // Bachelor of Arts in Communication
                'BA-ENG', // Bachelor of Arts in English
                'BA-ELS', // Bachelor of Arts in English Language Studies
                'BS-BIO', // Bachelor of Science in Biology
                'BS-MATH', // Bachelor of Science in Mathematics
                'BS-CHEM', // Bachelor of Science in Chemistry
                'DPA', // Doctor of Public Administration
                'MBA', // Master in Business Administration
                'MPA', // Master in Public Administration
                'BS-MGMTACCT', // Bachelor of Science in Management Accounting
                'BS-ENTREP', // Bachelor of Science in Entrepreneurship
                'BS-ACCT', // Bachelor of Science in Accountancy
                'BS-HM', // Bachelor of Science in Hospitality Management
                'BS-TOUR', // Bachelor of Science in Tourism Management
                'BS-CRIM', // Bachelor of Science in Criminology
                'BS-LEA', // Bachelor of Science in Law Enforcement Administration
                'BSIT', // Bachelor of Science in Information Technology
                'BSIS', // Bachelor of Science in Information Systems
                'BSCS', // Bachelor of Science in Computer Science
                'BLIS', // Bachelor of Library Information Science
                'MIT', // Master in Information Technology
                'BSE-ENG', // Bachelor of Secondary Education Major in English
                'BSE-FIL', // Bachelor of Secondary Education Major in Filipino
                'BSE-MATH', // Bachelor of Secondary Education Major in Mathematics
                'BSE-SS', // Bachelor of Secondary Education Major in Social Science
                'BPE', // Bachelor of Physical Education
                'BTLE-HE', // Bachelor of Technology & Livelihood Education Major in Home Economics
                'BTLE-ICT', // Bachelor of Technology & Livelihood Education Major in ICT
                'BTLE-AFA', // Bachelor of Technology & Livelihood Education Major in Agri-Fishery Arts
                'BTLE-IA', // Bachelor of Technology & Livelihood Education Major in Industrial Arts
                'BEED', // Bachelor of Elementary Education
                'BECED', // Bachelor of Early Childhood Education
                'BS-AE', // Bachelor of Science in Agricultural Engineering
                'BS-CE', // Bachelor of Science in Civil Engineering
                'MSAE-SWRM', // Master of Science in Agricultural Engineering major in Soil and Water Resource Management
                'MSAE-AM', // Master of Science in Agricultural Engineering major in Agricultural Machinery
                'MD', // Doctor of Medicine
                'BSN', // Bachelor of Science in Nursing
                'BS-FAS', // Bachelor of Science in Fisheries and Aquatic Sciences
                'DVM', // Doctor of Veterinary Medicine
                'BS-AH' // Bachelor of Science in Animal Husbandry
            ]),
            'year' => 'required|integer|min:1',
            'section' => 'required|integer|min:1',
        ]);

        // Generate new QR code if student_id changed
        if ($student->student_id !== $validated['student_id']) {
            $validated['qr_code'] = QrCode::format('svg')
                ->size(300)
                ->generate($validated['student_id']);
        }

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }

    public function downloadQR(Student $student)
    {
        $pdf = PDF::loadView('students.qr-pdf', compact('student'));
        return $pdf->download('qr-code-' . $student->student_id . '.pdf');
    }

    public function attendance(Student $student, Request $request)
    {
        $query = $student->attendanceRecords();

        if ($request->has('date')) {
            $query->whereDate('date', $request->date);
        }

        $attendanceRecords = $query->get();

        return view('students.attendance', compact('student', 'attendanceRecords'));
    }

    public function downloadAttendance(Student $student)
    {
        $attendanceRecords = $student->attendanceRecords()->get();
        $pdf = PDF::loadView('students.attendance-pdf', compact('student', 'attendanceRecords'));
        return $pdf->download('attendance-records-' . $student->student_id . '.pdf');
    }

    public function downloadBulk(Request $request)
    {
        $query = Student::query();
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            });
        }
        
        $students = $query->get();
        
        if ($students->isEmpty()) {
            return redirect()->back()->with('error', 'No students found to download.');
        }
        
        $pdf = PDF::loadView('students.bulk-qr-pdf', compact('students'));
        return $pdf->download('student-qr-codes.pdf');
    }

    public function bulkUpload()
    {
        return view('students.bulk-upload');
    }

    public function downloadTemplate()
    {
        return Excel::download(new StudentTemplateExport, 'student-registration-template.xlsx');
    }

    public function bulkStore(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|mimes:xlsx,xls|max:2048'
            ]);

            $import = new StudentsImport;
            
            try {
                Excel::import($import, $request->file('file'));
            } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
                $failures = $e->failures();
                $errors = [];

                foreach ($failures as $failure) {
                    $row = $failure->row();
                    $attribute = $failure->attribute();
                    $error = implode(', ', $failure->errors());
                    
                    // Make the error message more user-friendly
                    $attributeLabels = [
                        'email' => 'Email',
                        'student_id' => 'Student ID',
                        'first_name' => 'First Name',
                        'last_name' => 'Last Name',
                        'course' => 'Course',
                        'year' => 'Year',
                        'section' => 'Section'
                    ];
                    $attribute = $attributeLabels[$attribute] ?? $attribute;
                    $errors[] = "Row {$row}, {$attribute}: {$error}";
                }

                return redirect()->back()
                    ->with('error', 'Please fix the following errors:<br>' . implode('<br>', $errors))
                    ->withInput();
            } catch (\Exception $e) {
                return redirect()->back()
                    ->with('error', 'An unexpected error occurred during import: ' . $e->getMessage())
                    ->withInput();
            }

            if ($import->hasValidationErrors()) {
                $errors = [];
                foreach ($import->getValidationErrors() as $error) {
                    $errors[] = "Row {$error['row']}, {$error['field']}: {$error['message']}";
                }
                return redirect()->back()
                    ->with('error', 'Please fix the following errors:<br>' . implode('<br>', $errors))
                    ->withInput();
            }

            $newCount = $import->getNewRecordsCount();
            $addedIds = $import->getAddedStudentIds();

            if ($newCount === 0) {
                return redirect()->back()
                    ->with('warning', 'No new records added. All student IDs already exist in the database.')
                    ->withInput();
            }

            $message = "Successfully added student(s): " . implode(', ', $addedIds);

            return redirect()->route('students.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'An error occurred while processing the file: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function confirmDuplicateName(Request $request)
    {
        try {
            $validated = $request->validate([
                'student_id' => 'required|regex:/^\d{2}-\d{4,6}$/|unique:students',
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|unique:students',
                'course' => 'required|string',
                'year' => 'required|integer|min:1|max:10',
                'section' => 'required|integer|min:1|max:10',
            ]);

            // Generate QR code in SVG format
            $qrCode = QrCode::format('svg')
                ->size(300)
                ->generate($validated['student_id']);

            // Create student with QR code
            $student = Student::create([
                'student_id' => $validated['student_id'],
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'course' => $validated['course'],
                'year' => $validated['year'],
                'section' => $validated['section'],
                'qr_code' => $qrCode
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Student registered successfully.',
                'redirect' => route('students.index')
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while registering the student. Please try again.'
            ], 500);
        }
    }
}
