@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-6">Edit Student</h2>
                
                <form action="{{ route('students.update', $student) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="space-y-4">
                        <div>
                            <label for="student_id" class="block text-sm font-medium text-gray-700">Student ID</label>
                            <input type="text" 
                                   id="student_id" 
                                   name="student_id" 
                                   value="{{ old('student_id', $student->student_id) }}" 
                                   required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:ring-opacity-50">
                            @error('student_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="first_name" class="block text-sm font-medium text-gray-700">First Name</label>
                            <input type="text" 
                                   id="first_name" 
                                   name="first_name" 
                                   value="{{ old('first_name', $student->first_name) }}" 
                                   required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:ring-opacity-50">
                            @error('first_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="last_name" class="block text-sm font-medium text-gray-700">Last Name</label>
                            <input type="text" 
                                   id="last_name" 
                                   name="last_name" 
                                   value="{{ old('last_name', $student->last_name) }}" 
                                   required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:ring-opacity-50">
                            @error('last_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $student->email) }}" 
                                   required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:ring-opacity-50">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="course" class="block text-sm font-medium text-gray-700">Course</label>
                            <select id="course" 
                                    name="course" 
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:ring-opacity-50">
                                <option value="">Select Course</option>
                                <optgroup label="Agriculture & Environmental Sciences">
                                    <option value="BS-AGRO" {{ old('course', $student->course) == 'BS-AGRO' ? 'selected' : '' }}>Bachelor of Science major in Agronomy</option>
                                    <option value="BS-ANSCI" {{ old('course', $student->course) == 'BS-ANSCI' ? 'selected' : '' }}>Bachelor of Science major in Animal Science</option>
                                    <option value="BS-HORTI" {{ old('course', $student->course) == 'BS-HORTI' ? 'selected' : '' }}>Bachelor of Science major in Horticulture</option>
                                    <option value="BS-SOIL" {{ old('course', $student->course) == 'BS-SOIL' ? 'selected' : '' }}>Bachelor of Science major in Soil Science</option>
                                    <option value="BS-ENVSCI" {{ old('course', $student->course) == 'BS-ENVSCI' ? 'selected' : '' }}>Bachelor of Science in Environmental Science</option>
                                    <option value="BS-FORESTRY" {{ old('course', $student->course) == 'BS-FORESTRY' ? 'selected' : '' }}>Bachelor of Science in Forestry</option>
                                    <option value="BS-AGRIBUS" {{ old('course', $student->course) == 'BS-AGRIBUS' ? 'selected' : '' }}>Bachelor of Science in Agribusiness</option>
                                    <option value="BS-AH" {{ old('course', $student->course) == 'BS-AH' ? 'selected' : '' }}>Bachelor of Science in Animal Husbandry</option>
                                    <option value="BS-FAS" {{ old('course', $student->course) == 'BS-FAS' ? 'selected' : '' }}>Bachelor of Science in Fisheries and Aquatic Sciences</option>
                                </optgroup>
                                <optgroup label="Arts & Sciences">
                                    <option value="BA-COMM" {{ old('course', $student->course) == 'BA-COMM' ? 'selected' : '' }}>Bachelor of Arts in Communication</option>
                                    <option value="BA-ENG" {{ old('course', $student->course) == 'BA-ENG' ? 'selected' : '' }}>Bachelor of Arts in English</option>
                                    <option value="BA-ELS" {{ old('course', $student->course) == 'BA-ELS' ? 'selected' : '' }}>Bachelor of Arts in English Language Studies</option>
                                    <option value="BS-BIO" {{ old('course', $student->course) == 'BS-BIO' ? 'selected' : '' }}>Bachelor of Science in Biology</option>
                                    <option value="BS-MATH" {{ old('course', $student->course) == 'BS-MATH' ? 'selected' : '' }}>Bachelor of Science in Mathematics</option>
                                    <option value="BS-CHEM" {{ old('course', $student->course) == 'BS-CHEM' ? 'selected' : '' }}>Bachelor of Science in Chemistry</option>
                                    <option value="BLIS" {{ old('course', $student->course) == 'BLIS' ? 'selected' : '' }}>Bachelor of Library Information Science</option>
                                </optgroup>
                                <optgroup label="Business & Management">
                                    <option value="BS-MGMTACCT" {{ old('course', $student->course) == 'BS-MGMTACCT' ? 'selected' : '' }}>Bachelor of Science in Management Accounting</option>
                                    <option value="BS-ENTREP" {{ old('course', $student->course) == 'BS-ENTREP' ? 'selected' : '' }}>Bachelor of Science in Entrepreneurship</option>
                                    <option value="BS-ACCT" {{ old('course', $student->course) == 'BS-ACCT' ? 'selected' : '' }}>Bachelor of Science in Accountancy</option>
                                    <option value="BS-HM" {{ old('course', $student->course) == 'BS-HM' ? 'selected' : '' }}>Bachelor of Science in Hospitality Management</option>
                                    <option value="BS-TOUR" {{ old('course', $student->course) == 'BS-TOUR' ? 'selected' : '' }}>Bachelor of Science in Tourism Management</option>
                                    <option value="MBA" {{ old('course', $student->course) == 'MBA' ? 'selected' : '' }}>Master in Business Administration</option>
                                </optgroup>
                                <optgroup label="Criminal Justice">
                                    <option value="BS-CRIM" {{ old('course', $student->course) == 'BS-CRIM' ? 'selected' : '' }}>Bachelor of Science in Criminology</option>
                                    <option value="BS-LEA" {{ old('course', $student->course) == 'BS-LEA' ? 'selected' : '' }}>Bachelor of Science in Law Enforcement Administration</option>
                                </optgroup>
                                <optgroup label="Information Technology">
                                    <option value="BSIT" {{ old('course', $student->course) == 'BSIT' ? 'selected' : '' }}>Bachelor of Science in Information Technology</option>
                                    <option value="BSIS" {{ old('course', $student->course) == 'BSIS' ? 'selected' : '' }}>Bachelor of Science in Information Systems</option>
                                    <option value="BSCS" {{ old('course', $student->course) == 'BSCS' ? 'selected' : '' }}>Bachelor of Science in Computer Science</option>
                                    <option value="MIT" {{ old('course', $student->course) == 'MIT' ? 'selected' : '' }}>Master in Information Technology</option>
                                </optgroup>
                                <optgroup label="Education">
                                    <option value="BSE-ENG" {{ old('course', $student->course) == 'BSE-ENG' ? 'selected' : '' }}>Bachelor of Secondary Education Major in English</option>
                                    <option value="BSE-FIL" {{ old('course', $student->course) == 'BSE-FIL' ? 'selected' : '' }}>Bachelor of Secondary Education Major in Filipino</option>
                                    <option value="BSE-MATH" {{ old('course', $student->course) == 'BSE-MATH' ? 'selected' : '' }}>Bachelor of Secondary Education Major in Mathematics</option>
                                    <option value="BSE-SS" {{ old('course', $student->course) == 'BSE-SS' ? 'selected' : '' }}>Bachelor of Secondary Education Major in Social Science</option>
                                    <option value="BPE" {{ old('course', $student->course) == 'BPE' ? 'selected' : '' }}>Bachelor of Physical Education</option>
                                    <option value="BTLE-HE" {{ old('course', $student->course) == 'BTLE-HE' ? 'selected' : '' }}>Bachelor of Technology & Livelihood Education Major in Home Economics</option>
                                    <option value="BTLE-ICT" {{ old('course', $student->course) == 'BTLE-ICT' ? 'selected' : '' }}>Bachelor of Technology & Livelihood Education Major in ICT</option>
                                    <option value="BTLE-AFA" {{ old('course', $student->course) == 'BTLE-AFA' ? 'selected' : '' }}>Bachelor of Technology & Livelihood Education Major in Agri-Fishery Arts</option>
                                    <option value="BTLE-IA" {{ old('course', $student->course) == 'BTLE-IA' ? 'selected' : '' }}>Bachelor of Technology & Livelihood Education Major in Industrial Arts</option>
                                    <option value="BEED" {{ old('course', $student->course) == 'BEED' ? 'selected' : '' }}>Bachelor of Elementary Education</option>
                                    <option value="BECED" {{ old('course', $student->course) == 'BECED' ? 'selected' : '' }}>Bachelor of Early Childhood Education</option>
                                </optgroup>
                                <optgroup label="Engineering">
                                    <option value="BS-AE" {{ old('course', $student->course) == 'BS-AE' ? 'selected' : '' }}>Bachelor of Science in Agricultural Engineering</option>
                                    <option value="BS-CE" {{ old('course', $student->course) == 'BS-CE' ? 'selected' : '' }}>Bachelor of Science in Civil Engineering</option>
                                    <option value="MSAE-SWRM" {{ old('course', $student->course) == 'MSAE-SWRM' ? 'selected' : '' }}>Master of Science in Agricultural Engineering major in Soil and Water Resource Management</option>
                                    <option value="MSAE-AM" {{ old('course', $student->course) == 'MSAE-AM' ? 'selected' : '' }}>Master of Science in Agricultural Engineering major in Agricultural Machinery</option>
                                </optgroup>
                                <optgroup label="Health Sciences">
                                    <option value="MD" {{ old('course', $student->course) == 'MD' ? 'selected' : '' }}>Doctor of Medicine</option>
                                    <option value="BSN" {{ old('course', $student->course) == 'BSN' ? 'selected' : '' }}>Bachelor of Science in Nursing</option>
                                    <option value="DVM" {{ old('course', $student->course) == 'DVM' ? 'selected' : '' }}>Doctor of Veterinary Medicine</option>
                                </optgroup>
                                <optgroup label="Public Administration">
                                    <option value="DPA" {{ old('course', $student->course) == 'DPA' ? 'selected' : '' }}>Doctor of Public Administration</option>
                                    <option value="MPA" {{ old('course', $student->course) == 'MPA' ? 'selected' : '' }}>Master in Public Administration</option>
                                </optgroup>
                            </select>
                            @error('course')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="year" class="block text-sm font-medium text-gray-700">Year</label>
                            <input type="number" 
                                   id="year" 
                                    name="year" 
                                   value="{{ old('year', $student->year) }}" 
                                    required
                                   min="1"
                                   placeholder="Enter Year Level"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:ring-opacity-50">
                            @error('year')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="section" class="block text-sm font-medium text-gray-700">Section</label>
                            <input type="number" 
                                   id="section" 
                                    name="section" 
                                   value="{{ old('section', $student->section) }}" 
                                    required
                                   min="1"
                                   placeholder="Enter Section Number"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:ring-opacity-50">
                            @error('section')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end gap-3">
                        <a href="{{ route('students.index') }}" 
                           class="px-4 py-2 bg-brand-100 text-brand-300 rounded-md hover:bg-brand-50 transition-colors duration-200">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-4 py-2 bg-brand-300 text-white rounded-md hover:bg-brand-200 transition-colors duration-200">
                            Update Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 