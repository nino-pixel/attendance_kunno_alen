<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class StudentsImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnError, SkipsOnFailure, WithBatchInserts, WithChunkReading, SkipsEmptyRows
{
    use Importable, SkipsErrors, SkipsFailures;

    protected $processedStudentIds = [];
    protected $newRecords = 0;
    protected $skippedRecords = 0;
    protected $existingStudentIds = [];
    protected $validationErrors = [];
    protected $addedStudentIds = [];
    protected $existingEmails = [];

    protected $allowedCourses = [
        'BS-AGRO', 'BS-ANSCI', 'BS-HORTI', 'BS-SOIL', 'BS-ENVSCI', 'BS-FORESTRY', 
        'BS-AGRIBUS', 'BA-COMM', 'BA-ENG', 'BA-ELS', 'BS-BIO', 'BS-MATH', 'BS-CHEM', 
        'DPA', 'MBA', 'MPA', 'BS-MGMTACCT', 'BS-ENTREP', 'BS-ACCT', 'BS-HM', 'BS-TOUR', 
        'BS-CRIM', 'BS-LEA', 'BSIT', 'BSIS', 'BSCS', 'BLIS', 'MIT', 'BSE-ENG', 'BSE-FIL', 
        'BSE-MATH', 'BSE-SS', 'BPE', 'BTLE-HE', 'BTLE-ICT', 'BTLE-AFA', 'BTLE-IA', 'BEED', 
        'BECED', 'BS-AE', 'BS-CE', 'MSAE-SWRM', 'MSAE-AM', 'MD', 'BSN', 'BS-FAS', 'DVM', 'BS-AH'
    ];

    public function __construct()
    {
        // Pre-load all existing student IDs and emails for faster checking
        $this->existingStudentIds = Student::pluck('student_id')->toArray();
        $this->existingEmails = Student::pluck('email')->toArray();
    }

    public function model(array $row)
    {
        // Trim all input values
        $row = array_map('trim', $row);

        // Skip empty rows
        if (empty($row['student_id'])) {
            return null;
        }

        // Skip example rows (the first two rows with example data)
        if ($row['student_id'] === '22-0657' || $row['student_id'] === '22-0658') {
            return null;
        }

        // If student ID exists in database, silently skip it
        if (Student::where('student_id', $row['student_id'])->exists()) {
            $this->skippedRecords++;
            return null;
        }

        // If email exists in database, silently skip it
        if (Student::where('email', $row['email'])->exists()) {
            $this->skippedRecords++;
            return null;
        }

        // Validate the new record
        $validationErrors = [];

        // Validate student ID format for new records
        if (!preg_match('/^\d{2}-\d{4,6}$/', $row['student_id'])) {
            $validationErrors[] = "Student ID must be in format: YY-XXXX to YY-XXXXXX (e.g., 22-1234, 22-123456)";
        }
        
        if (empty($row['first_name'])) {
            $validationErrors[] = "First name is required";
        }
        if (empty($row['last_name'])) {
            $validationErrors[] = "Last name is required";
        }
        if (empty($row['email'])) {
            $validationErrors[] = "Email address is required";
        } elseif (!filter_var($row['email'], FILTER_VALIDATE_EMAIL)) {
            $validationErrors[] = "Invalid email format";
        }
        if (empty($row['course'])) {
            $validationErrors[] = "Course is required";
        } elseif (!in_array(strtoupper($row['course']), $this->allowedCourses)) {
            $validationErrors[] = "Invalid course code '{$row['course']}'. Must be one of: " . implode(', ', $this->allowedCourses);
        }
        if (empty($row['year'])) {
            $validationErrors[] = "Year is required";
        } elseif (!preg_match('/^([1-9]|10)$/', (string)$row['year'])) {
            $validationErrors[] = "Year must be between 1 and 10";
        }
        if (empty($row['section'])) {
            $validationErrors[] = "Section is required";
        } elseif (!preg_match('/^[1-9][0-9]*$/', (string)$row['section'])) {
            $validationErrors[] = "Section must be a positive number";
        }

        if (!empty($validationErrors)) {
            foreach ($validationErrors as $error) {
                $this->validationErrors[] = ['row' => $this->getRowCount(), 'field' => 'Validation', 'message' => $error];
            }
            return null;
        }

        // Check for duplicates within the current import file
        if (in_array($row['student_id'], $this->processedStudentIds)) {
            $this->validationErrors[] = ['row' => $this->getRowCount(), 'field' => 'Student ID', 'message' => "Duplicate student ID {$row['student_id']} found in the file"];
            return null;
        }

        // Add to processed records
        $this->processedStudentIds[] = $row['student_id'];
        $this->addedStudentIds[] = $row['student_id'];

        // Generate QR code as SVG string
        try {
            $qrCode = QrCode::format('svg')
                ->size(300)
                ->generate($row['student_id']);
        } catch (\Exception $e) {
            $this->validationErrors[] = ['row' => $this->getRowCount(), 'field' => 'QR Code', 'message' => "Failed to generate QR code"];
            return null;
        }

        $this->newRecords++;

        try {
            $student = new Student([
                'student_id' => $row['student_id'],
                'first_name' => ucfirst(strtolower($row['first_name'])),
                'last_name' => ucfirst(strtolower($row['last_name'])),
                'email' => strtolower($row['email']),
                'course' => strtoupper($row['course']),
                'year' => (string)$row['year'],
                'section' => (string)$row['section'],
                'qr_code' => $qrCode,
            ]);

            return $student;
        } catch (\Exception $e) {
            $this->validationErrors[] = ['row' => $this->getRowCount(), 'field' => 'General', 'message' => "Failed to create student record: {$e->getMessage()}"];
            return null;
        }
    }

    public function rules(): array
    {
        return [
            'student_id' => ['required', 'string', 'regex:/^\d{2}-\d{4,6}$/'],
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'course' => ['required', 'string', 'max:255', function($attribute, $value, $fail) {
                if (!in_array(strtoupper($value), $this->allowedCourses)) {
                    $fail("The course must be one of: " . implode(', ', $this->allowedCourses));
                }
            }],
            'year' => ['required', function($attribute, $value, $fail) {
                $stringValue = (string)$value;
                if (!preg_match('/^([1-9]|10)$/', $stringValue)) {
                    $fail('The year must be a number between 1 and 10.');
                }
            }],
            'section' => ['required', function($attribute, $value, $fail) {
                $stringValue = (string)$value;
                if (!preg_match('/^[1-9][0-9]*$/', $stringValue)) {
                    $fail('The section must be a positive number.');
                }
            }],
        ];
    }

    public function customValidationMessages()
    {
        return [
            'student_id.required' => 'Student ID is required',
            'student_id.regex' => 'Student ID must be in format: YY-XXXX to YY-XXXXXX (e.g., 22-1234, 22-123456)',
            'first_name.required' => 'First name is required',
            'last_name.required' => 'Last name is required',
            'email.required' => 'Email address is required',
            'email.email' => 'Invalid email format',
            'course.required' => 'Course is required',
            'year.required' => 'Year is required',
            'section.required' => 'Section is required',
        ];
    }

    public function getNewRecordsCount()
    {
        return $this->newRecords;
    }

    public function getSkippedRecordsCount()
    {
        return $this->skippedRecords;
    }

    public function batchSize(): int
    {
        return 100;
    }

    public function chunkSize(): int
    {
        return 100;
    }

    public function getAddedStudentIds()
    {
        return $this->addedStudentIds;
    }

    public function getRowCount(): int
    {
        return count($this->processedStudentIds) + $this->skippedRecords + 2;
    }

    public function getValidationErrors()
    {
        return $this->validationErrors;
    }

    public function hasValidationErrors()
    {
        return !empty($this->validationErrors);
    }
} 