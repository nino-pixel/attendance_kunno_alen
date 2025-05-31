<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;

class StudentTemplateExport implements FromArray, WithHeadings, WithStyles
{
    public function array(): array
    {
        // Get existing students
        $students = Student::all()->map(function($student) {
            return [
                $student->student_id,
                $student->first_name,
                $student->last_name,
                $student->email,
                $student->course,
                $student->year,
                $student->section
            ];
        })->toArray();

        // Add example data at the top
        array_unshift($students, 
            [
                '22-0657',           // Student ID format: YY-XXXX
                'Juan',              // First name
                'Dela Cruz',         // Last name
                'juan.cruz@isu.edu.ph', // Email
                'BSIT',              // Course code
                '3',                 // Year (1-5)
                '1'                  // Section (positive number)
            ],
            [
                '22-0658',
                'Maria',
                'Santos',
                'maria.santos@isu.edu.ph',
                'BSN',
                '2',
                '1'
            ]
        );

        return $students;
    }

    public function headings(): array
    {
        return [
            'student_id',
            'first_name',
            'last_name',
            'email',
            'course',
            'year',
            'section'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Style the header row
        $headerStyle = [
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FB923C']
            ]
        ];

        // Style the example data
        $exampleStyle = [
            'font' => [
                'italic' => true,
                'color' => ['rgb' => '666666']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F3F4F6']
            ]
        ];

        // Style existing data
        $existingDataStyle = [
            'font' => [
                'color' => ['rgb' => '000000']
            ]
        ];

        // Apply styles
        $sheet->getStyle('A1:G1')->applyFromArray($headerStyle);
        $sheet->getStyle('A2:G3')->applyFromArray($exampleStyle); // Example rows
        
        // If there are existing records, style them
        $lastRow = $sheet->getHighestRow();
        if ($lastRow > 3) {
            $sheet->getStyle('A4:G'.$lastRow)->applyFromArray($existingDataStyle);
        }

        // Add column widths
        $sheet->getColumnDimension('A')->setWidth(20); // Student ID
        $sheet->getColumnDimension('B')->setWidth(20); // First Name
        $sheet->getColumnDimension('C')->setWidth(20); // Last Name
        $sheet->getColumnDimension('D')->setWidth(35); // Email
        $sheet->getColumnDimension('E')->setWidth(15); // Course
        $sheet->getColumnDimension('F')->setWidth(15); // Year
        $sheet->getColumnDimension('G')->setWidth(15); // Section

        // Add data validation for year
        $validation = $sheet->getCell('F2')->getDataValidation();
        $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
        $validation->setAllowBlank(false);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Invalid Year');
        $validation->setError('Year must be between 1 and 5');
        $validation->setPromptTitle('Year');
        $validation->setPrompt('Enter a year between 1 and 5');
        $validation->setFormula1(1);
        $validation->setFormula2(5);
        $validation->setSqref('F2:F1000');

        // Add data validation for section
        $validation = $sheet->getCell('G2')->getDataValidation();
        $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_WHOLE);
        $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_STOP);
        $validation->setAllowBlank(false);
        $validation->setShowInputMessage(true);
        $validation->setShowErrorMessage(true);
        $validation->setErrorTitle('Invalid Section');
        $validation->setError('Section must be a positive number');
        $validation->setPromptTitle('Section');
        $validation->setPrompt('Enter a positive number');
        $validation->setFormula1(1);
        $validation->setSqref('G2:G1000');

        // Add comments with allowed course codes
        $comment = $sheet->getComment('E2');
        $comment->setAuthor('Template');
        $comment->getText()->createTextRun("Allowed course codes:\n");
        $courses = [
            'BS-AGRO', 'BS-ANSCI', 'BS-HORTI', 'BS-SOIL', 'BS-ENVSCI', 'BS-FORESTRY', 
            'BS-AGRIBUS', 'BA-COMM', 'BA-ENG', 'BA-ELS', 'BS-BIO', 'BS-MATH', 'BS-CHEM', 
            'DPA', 'MBA', 'MPA', 'BS-MGMTACCT', 'BS-ENTREP', 'BS-ACCT', 'BS-HM', 'BS-TOUR', 
            'BS-CRIM', 'BS-LEA', 'BSIT', 'BSIS', 'BSCS', 'BLIS', 'MIT', 'BSE-ENG', 'BSE-FIL', 
            'BSE-MATH', 'BSE-SS', 'BPE', 'BTLE-HE', 'BTLE-ICT', 'BTLE-AFA', 'BTLE-IA', 'BEED', 
            'BECED', 'BS-AE', 'BS-CE', 'MSAE-SWRM', 'MSAE-AM', 'MD', 'BSN', 'BS-FAS', 'DVM', 'BS-AH'
        ];
        $comment->getText()->createTextRun(implode(", ", $courses));

        // Add comments with format requirements
        $comment = $sheet->getComment('A1');
        $comment->setAuthor('Template');
        $comment->getText()->createTextRun("Format: YY-XXXX (e.g., 22-0657)");

        $comment = $sheet->getComment('F1');
        $comment->setAuthor('Template');
        $comment->getText()->createTextRun("Must be between 1 and 5");

        $comment = $sheet->getComment('G1');
        $comment->setAuthor('Template');
        $comment->getText()->createTextRun("Must be a positive number");

        // Freeze the header row
        $sheet->freezePane('A2');
    }
} 