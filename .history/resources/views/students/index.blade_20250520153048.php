@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 pt-[10px] pb-2">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-semibold text-gray-900">Students</h1>
                <div class="flex gap-3">
                    <button onclick="openAddStudentModal()" class="inline-flex items-center px-4 py-2 bg-brand-300 hover:bg-brand-200 text-white rounded-lg transition-colors duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Add Student
                    </button>
                    <button onclick="openBulkUploadModal()" class="inline-flex items-center px-4 py-2 bg-brand-100 hover:bg-brand-200 text-brand-700 rounded-lg transition-colors duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                        </svg>
                        Bulk Upload
                    </button>
                    <a href="{{ route('students.download-bulk') }}" class="inline-flex items-center px-4 py-2 bg-brand-300 hover:bg-brand-200 text-white rounded-lg transition-colors duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download All QR Codes
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 overflow-hidden">
            <!-- Search and Filters -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden mb-6">
                <div class="p-6">
                    <!-- Search Form -->
                    <form action="{{ route('students.index') }}" method="GET" class="mb-2">
                        <div class="flex gap-2">
                            <div class="flex-1">
                                <input type="text" 
                                       name="search" 
                                       value="{{ request('search') }}"
                                       placeholder="Search by name or ID..."
                                       class="w-full rounded-lg border-brand-100 bg-brand-50 text-brand-700 focus:border-brand-300 focus:ring focus:ring-brand-200 focus:ring-opacity-50 hover:border-brand-200 transition-colors duration-200 py-1.5 text-sm">
                            </div>
                            <button type="submit" class="px-3 py-1.5 bg-brand-300 hover:bg-brand-200 text-white rounded-lg transition-colors duration-200 min-w-[70px] text-sm">
                                Search
                            </button>
                            @if(request('search'))
                                <a href="{{ route('students.index', array_merge(request()->except('search'), ['search' => null])) }}" 
                                   class="px-3 py-1.5 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors duration-200 min-w-[70px] text-center text-sm">
                                    Clear
                                </a>
                            @endif
                        </div>
                    </form>
                            
                    <!-- Filters Form -->
                    <form action="{{ route('students.index') }}" method="GET" class="flex flex-wrap gap-2 items-end">
                        <div class="flex-1">
                            <label class="block text-xs font-medium text-gray-700 mb-1">Course</label>
                                <select name="course" 
                                    class="w-full rounded-lg border-brand-100 bg-brand-50 text-brand-700 focus:border-brand-300 focus:ring focus:ring-brand-200 focus:ring-opacity-50 hover:border-brand-200 transition-colors duration-200 py-1.5 text-sm">
                                <option value="">All Courses</option>
                                    <optgroup label="Agriculture & Environmental Sciences" class="bg-white text-brand-700">
                                        <option value="BS-AGRO" {{ request('course') == 'BS-AGRO' ? 'selected' : '' }}>Bachelor of Science major in Agronomy</option>
                                        <option value="BS-ANSCI" {{ request('course') == 'BS-ANSCI' ? 'selected' : '' }}>Bachelor of Science major in Animal Science</option>
                                        <option value="BS-HORTI" {{ request('course') == 'BS-HORTI' ? 'selected' : '' }}>Bachelor of Science major in Horticulture</option>
                                        <option value="BS-SOIL" {{ request('course') == 'BS-SOIL' ? 'selected' : '' }}>Bachelor of Science major in Soil Science</option>
                                        <option value="BS-ENVSCI" {{ request('course') == 'BS-ENVSCI' ? 'selected' : '' }}>Bachelor of Science in Environmental Science</option>
                                        <option value="BS-FORESTRY" {{ request('course') == 'BS-FORESTRY' ? 'selected' : '' }}>Bachelor of Science in Forestry</option>
                                        <option value="BS-AGRIBUS" {{ request('course') == 'BS-AGRIBUS' ? 'selected' : '' }}>Bachelor of Science in Agribusiness</option>
                                        <option value="BS-AH" {{ request('course') == 'BS-AH' ? 'selected' : '' }}>Bachelor of Science in Animal Husbandry</option>
                                        <option value="BS-FAS" {{ request('course') == 'BS-FAS' ? 'selected' : '' }}>Bachelor of Science in Fisheries and Aquatic Sciences</option>
                                    </optgroup>
                                    <optgroup label="Arts & Sciences" class="bg-white text-brand-700">
                                        <option value="BA-COMM" {{ request('course') == 'BA-COMM' ? 'selected' : '' }}>Bachelor of Arts in Communication</option>
                                        <option value="BA-ENG" {{ request('course') == 'BA-ENG' ? 'selected' : '' }}>Bachelor of Arts in English</option>
                                        <option value="BA-ELS" {{ request('course') == 'BA-ELS' ? 'selected' : '' }}>Bachelor of Arts in English Language Studies</option>
                                        <option value="BS-BIO" {{ request('course') == 'BS-BIO' ? 'selected' : '' }}>Bachelor of Science in Biology</option>
                                        <option value="BS-MATH" {{ request('course') == 'BS-MATH' ? 'selected' : '' }}>Bachelor of Science in Mathematics</option>
                                        <option value="BS-CHEM" {{ request('course') == 'BS-CHEM' ? 'selected' : '' }}>Bachelor of Science in Chemistry</option>
                                        <option value="BLIS" {{ request('course') == 'BLIS' ? 'selected' : '' }}>Bachelor of Library Information Science</option>
                                    </optgroup>
                                    <optgroup label="Business & Management" class="bg-white text-brand-700">
                                        <option value="BS-MGMTACCT" {{ request('course') == 'BS-MGMTACCT' ? 'selected' : '' }}>Bachelor of Science in Management Accounting</option>
                                        <option value="BS-ENTREP" {{ request('course') == 'BS-ENTREP' ? 'selected' : '' }}>Bachelor of Science in Entrepreneurship</option>
                                        <option value="BS-ACCT" {{ request('course') == 'BS-ACCT' ? 'selected' : '' }}>Bachelor of Science in Accountancy</option>
                                        <option value="BS-HM" {{ request('course') == 'BS-HM' ? 'selected' : '' }}>Bachelor of Science in Hospitality Management</option>
                                        <option value="BS-TOUR" {{ request('course') == 'BS-TOUR' ? 'selected' : '' }}>Bachelor of Science in Tourism Management</option>
                                        <option value="MBA" {{ request('course') == 'MBA' ? 'selected' : '' }}>Master in Business Administration</option>
                                    </optgroup>
                                    <optgroup label="Criminal Justice" class="bg-white text-brand-700">
                                        <option value="BS-CRIM" {{ request('course') == 'BS-CRIM' ? 'selected' : '' }}>Bachelor of Science in Criminology</option>
                                        <option value="BS-LEA" {{ request('course') == 'BS-LEA' ? 'selected' : '' }}>Bachelor of Science in Law Enforcement Administration</option>
                                    </optgroup>
                                    <optgroup label="Information Technology" class="bg-white text-brand-700">
                                        <option value="BSIT" {{ request('course') == 'BSIT' ? 'selected' : '' }}>Bachelor of Science in Information Technology</option>
                                        <option value="BSIS" {{ request('course') == 'BSIS' ? 'selected' : '' }}>Bachelor of Science in Information Systems</option>
                                        <option value="BSCS" {{ request('course') == 'BSCS' ? 'selected' : '' }}>Bachelor of Science in Computer Science</option>
                                        <option value="MIT" {{ request('course') == 'MIT' ? 'selected' : '' }}>Master in Information Technology</option>
                                    </optgroup>
                                    <optgroup label="Education" class="bg-white text-brand-700">
                                        <option value="BSE-ENG" {{ request('course') == 'BSE-ENG' ? 'selected' : '' }}>Bachelor of Secondary Education Major in English</option>
                                        <option value="BSE-FIL" {{ request('course') == 'BSE-FIL' ? 'selected' : '' }}>Bachelor of Secondary Education Major in Filipino</option>
                                        <option value="BSE-MATH" {{ request('course') == 'BSE-MATH' ? 'selected' : '' }}>Bachelor of Secondary Education Major in Mathematics</option>
                                        <option value="BSE-SS" {{ request('course') == 'BSE-SS' ? 'selected' : '' }}>Bachelor of Secondary Education Major in Social Science</option>
                                        <option value="BPE" {{ request('course') == 'BPE' ? 'selected' : '' }}>Bachelor of Physical Education</option>
                                        <option value="BTLE-HE" {{ request('course') == 'BTLE-HE' ? 'selected' : '' }}>Bachelor of Technology & Livelihood Education Major in Home Economics</option>
                                        <option value="BTLE-ICT" {{ request('course') == 'BTLE-ICT' ? 'selected' : '' }}>Bachelor of Technology & Livelihood Education Major in ICT</option>
                                        <option value="BTLE-AFA" {{ request('course') == 'BTLE-AFA' ? 'selected' : '' }}>Bachelor of Technology & Livelihood Education Major in Agri-Fishery Arts</option>
                                        <option value="BTLE-IA" {{ request('course') == 'BTLE-IA' ? 'selected' : '' }}>Bachelor of Technology & Livelihood Education Major in Industrial Arts</option>
                                        <option value="BEED" {{ request('course') == 'BEED' ? 'selected' : '' }}>Bachelor of Elementary Education</option>
                                        <option value="BECED" {{ request('course') == 'BECED' ? 'selected' : '' }}>Bachelor of Early Childhood Education</option>
                                    </optgroup>
                                    <optgroup label="Engineering" class="bg-white text-brand-700">
                                        <option value="BS-AE" {{ request('course') == 'BS-AE' ? 'selected' : '' }}>Bachelor of Science in Agricultural Engineering</option>
                                        <option value="BS-CE" {{ request('course') == 'BS-CE' ? 'selected' : '' }}>Bachelor of Science in Civil Engineering</option>
                                        <option value="MSAE-SWRM" {{ request('course') == 'MSAE-SWRM' ? 'selected' : '' }}>Master of Science in Agricultural Engineering major in Soil and Water Resource Management</option>
                                        <option value="MSAE-AM" {{ request('course') == 'MSAE-AM' ? 'selected' : '' }}>Master of Science in Agricultural Engineering major in Agricultural Machinery</option>
                                    </optgroup>
                                    <optgroup label="Health Sciences" class="bg-white text-brand-700">
                                        <option value="MD" {{ request('course') == 'MD' ? 'selected' : '' }}>Doctor of Medicine</option>
                                        <option value="BSN" {{ request('course') == 'BSN' ? 'selected' : '' }}>Bachelor of Science in Nursing</option>
                                        <option value="DVM" {{ request('course') == 'DVM' ? 'selected' : '' }}>Doctor of Veterinary Medicine</option>
                                    </optgroup>
                                    <optgroup label="Public Administration" class="bg-white text-brand-700">
                                        <option value="DPA" {{ request('course') == 'DPA' ? 'selected' : '' }}>Doctor of Public Administration</option>
                                        <option value="MPA" {{ request('course') == 'MPA' ? 'selected' : '' }}>Master in Public Administration</option>
                                    </optgroup>
                                </select>
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Year</label>
                                <input type="number" 
                                       name="year" 
                                       min="1"
                                       placeholder="Year Level"
                                       value="{{ request('year') }}"
                                       class="rounded-lg border-brand-100 bg-brand-50 text-brand-700 focus:border-brand-300 focus:ring focus:ring-brand-200 focus:ring-opacity-50 hover:border-brand-200 transition-colors duration-200 w-24 py-1.5 text-sm">
                        </div>

                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Section</label>
                                <input type="number" 
                                       name="section" 
                                       min="1"
                                       placeholder="Section"
                                       value="{{ request('section') }}"
                                       class="rounded-lg border-brand-100 bg-brand-50 text-brand-700 focus:border-brand-300 focus:ring focus:ring-brand-200 focus:ring-opacity-50 hover:border-brand-200 transition-colors duration-200 w-24 py-1.5 text-sm">
                        </div>

                                <button type="submit" class="px-3 py-1.5 bg-brand-300 hover:bg-brand-200 text-white rounded-lg transition-colors duration-200 min-w-[70px] text-sm">
                                    Filter
                                </button>
                        @if(request('course') || request('year') || request('section'))
                            <a href="{{ route('students.index', request()->only('search')) }}" 
                               class="px-3 py-1.5 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors duration-200 min-w-[70px] text-center text-sm">
                                Clear Filters
                                    </a>
                                @endif
                        </form>
                </div>
            </div>

            <!-- Bulk Upload Modal -->
            <div id="bulkUploadModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
                    <div class="p-6">
                        <!-- Header with close button -->
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl font-semibold text-gray-900">Bulk Upload Students</h2>
                            <button onclick="closeBulkUploadModal()" class="text-gray-400 hover:text-gray-500">
                                <span class="text-xl">×</span>
                            </button>
                        </div>

                        <!-- Instructions Box -->
                        <div class="bg-[#e3f2fd] p-4 mb-6 rounded-lg">
                            <div class="border-l-4 border-[#1976d2] pl-4">
                                <p class="text-[#1976d2] font-medium mb-2">Instructions:</p>
                                <ol class="text-[#1976d2] space-y-1 text-sm">
                                    <li>1. Download the template file using the button below</li>
                                    <li>2. Fill in the required fields:</li>
                                    <ul class="ml-4 space-y-1">
                                        <li>• Student ID (format: YY-XXXX, e.g., 22-0657)</li>
                                        <li>• First Name</li>
                                        <li>• Last Name</li>
                                        <li>• Email (must be unique)</li>
                                        <li>• Course Code (e.g., BSIT, BSN, etc.)</li>
                                        <li>• Year (1-5)</li>
                                        <li>• Section (positive number)</li>
                                    </ul>
                                    <li>3. Save the file in Excel format (.xlsx)</li>
                                    <li>4. Upload the file using the form below</li>
                                </ol>
                            </div>
                        </div>

                        <!-- Download Template Button -->
                        <button onclick="window.location.href='{{ route('students.downloadTemplate') }}'" 
                                class="w-full mb-6 inline-flex items-center justify-center px-4 py-2 bg-brand-300 hover:bg-brand-200 text-white rounded-lg transition-colors duration-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Download Template
                        </button>

                        <form action="{{ route('students.bulkStore') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="space-y-4">
                                <p class="text-sm font-medium text-gray-700">Select Excel File</p>
                                
                                <!-- Choose File Button -->
                                <div class="relative">
                                    <label for="fileInput" class="inline-flex items-center px-4 py-2 bg-brand-300 hover:bg-brand-200 text-white rounded-lg transition-colors duration-200 cursor-pointer">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        Choose File
                                    </label>
                                    <input type="file" 
                                           name="file" 
                                           id="fileInput"
                                           accept=".xlsx,.xls" 
                                           required
                                           style="opacity: 0; position: absolute; left: -9999px;"
                                           aria-label="Upload Excel file">
                                    <div id="selectedFileName" class="mt-2 text-sm text-gray-600"></div>
                                </div>

                                <div class="flex justify-between pt-4">
                                    <button type="button" 
                                            onclick="closeBulkUploadModal()" 
                                            class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200">
                                        Cancel
                                    </button>
                                    <button type="submit" 
                                            class="px-6 py-2 bg-brand-300 hover:bg-brand-200 text-white rounded-lg transition-colors duration-200">
                                        Upload Students
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Add Student Modal -->
            <div id="addStudentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-start justify-center z-50 overflow-y-auto p-4">
                <div class="relative bg-white rounded-lg shadow-xl max-w-md w-full mx-auto my-6" style="min-height: min-content; max-height: calc(100vh - 2rem);">
                    <div class="overflow-y-auto p-6" style="max-height: calc(100vh - 4rem);">
                        <!-- Header with close button -->
                        <div class="sticky top-0 bg-white mb-6 z-10">
                            <div class="flex justify-between items-center">
                                <h2 class="text-xl font-semibold text-gray-900">Add Student</h2>
                                <button onclick="closeAddStudentModal()" class="text-gray-400 hover:text-gray-500">
                                    <span class="text-xl">×</span>
                                </button>
                            </div>
                        </div>

                        <form id="addStudentForm" action="{{ route('students.store') }}" method="POST">
                            @csrf
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Student ID</label>
                                    <input type="text" 
                                           name="student_id" 
                                           required
                                           placeholder="YY-XXXX (e.g., 22-0657)"
                                           class="w-full rounded-lg border-brand-100 bg-brand-50 text-brand-700 focus:border-brand-300 focus:ring focus:ring-brand-200 focus:ring-opacity-50 hover:border-brand-200 transition-colors duration-200">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                    <input type="text" 
                                           name="first_name" 
                                           required
                                           class="w-full rounded-lg border-brand-100 bg-brand-50 text-brand-700 focus:border-brand-300 focus:ring focus:ring-brand-200 focus:ring-opacity-50 hover:border-brand-200 transition-colors duration-200">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                    <input type="text" 
                                           name="last_name" 
                                           required
                                           class="w-full rounded-lg border-brand-100 bg-brand-50 text-brand-700 focus:border-brand-300 focus:ring focus:ring-brand-200 focus:ring-opacity-50 hover:border-brand-200 transition-colors duration-200">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input type="email" 
                                           name="email" 
                                           required
                                           class="w-full rounded-lg border-brand-100 bg-brand-50 text-brand-700 focus:border-brand-300 focus:ring focus:ring-brand-200 focus:ring-opacity-50 hover:border-brand-200 transition-colors duration-200">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Course</label>
                                    <select name="course" 
                                            required
                                            class="w-full rounded-lg border-brand-100 bg-brand-50 text-brand-700 focus:border-brand-300 focus:ring focus:ring-brand-200 focus:ring-opacity-50 hover:border-brand-200 transition-colors duration-200">
                                        <option value="">Select Course</option>
                                        <optgroup label="Agriculture & Environmental Sciences">
                                            <option value="BS-AGRO">Bachelor of Science major in Agronomy</option>
                                            <option value="BS-ANSCI">Bachelor of Science major in Animal Science</option>
                                            <option value="BS-HORTI">Bachelor of Science major in Horticulture</option>
                                            <option value="BS-SOIL">Bachelor of Science major in Soil Science</option>
                                            <option value="BS-ENVSCI">Bachelor of Science in Environmental Science</option>
                                            <option value="BS-FORESTRY">Bachelor of Science in Forestry</option>
                                            <option value="BS-AGRIBUS">Bachelor of Science in Agribusiness</option>
                                            <option value="BS-AH">Bachelor of Science in Animal Husbandry</option>
                                            <option value="BS-FAS">Bachelor of Science in Fisheries and Aquatic Sciences</option>
                                        </optgroup>
                                        <optgroup label="Arts & Sciences">
                                            <option value="BA-COMM">Bachelor of Arts in Communication</option>
                                            <option value="BA-ENG">Bachelor of Arts in English</option>
                                            <option value="BA-ELS">Bachelor of Arts in English Language Studies</option>
                                            <option value="BS-BIO">Bachelor of Science in Biology</option>
                                            <option value="BS-MATH">Bachelor of Science in Mathematics</option>
                                            <option value="BS-CHEM">Bachelor of Science in Chemistry</option>
                                            <option value="BLIS">Bachelor of Library Information Science</option>
                                        </optgroup>
                                        <optgroup label="Business & Management">
                                            <option value="BS-MGMTACCT">Bachelor of Science in Management Accounting</option>
                                            <option value="BS-ENTREP">Bachelor of Science in Entrepreneurship</option>
                                            <option value="BS-ACCT">Bachelor of Science in Accountancy</option>
                                            <option value="BS-HM">Bachelor of Science in Hospitality Management</option>
                                            <option value="BS-TOUR">Bachelor of Science in Tourism Management</option>
                                            <option value="MBA">Master in Business Administration</option>
                                        </optgroup>
                                        <optgroup label="Criminal Justice">
                                            <option value="BS-CRIM">Bachelor of Science in Criminology</option>
                                            <option value="BS-LEA">Bachelor of Science in Law Enforcement Administration</option>
                                        </optgroup>
                                        <optgroup label="Information Technology">
                                            <option value="BSIT">Bachelor of Science in Information Technology</option>
                                            <option value="BSIS">Bachelor of Science in Information Systems</option>
                                            <option value="BSCS">Bachelor of Science in Computer Science</option>
                                            <option value="MIT">Master in Information Technology</option>
                                        </optgroup>
                                        <optgroup label="Education">
                                            <option value="BSE-ENG">Bachelor of Secondary Education Major in English</option>
                                            <option value="BSE-FIL">Bachelor of Secondary Education Major in Filipino</option>
                                            <option value="BSE-MATH">Bachelor of Secondary Education Major in Mathematics</option>
                                            <option value="BSE-SS">Bachelor of Secondary Education Major in Social Science</option>
                                            <option value="BPE">Bachelor of Physical Education</option>
                                            <option value="BTLE-HE">Bachelor of Technology & Livelihood Education Major in Home Economics</option>
                                            <option value="BTLE-ICT">Bachelor of Technology & Livelihood Education Major in ICT</option>
                                            <option value="BTLE-AFA">Bachelor of Technology & Livelihood Education Major in Agri-Fishery Arts</option>
                                            <option value="BTLE-IA">Bachelor of Technology & Livelihood Education Major in Industrial Arts</option>
                                            <option value="BEED">Bachelor of Elementary Education</option>
                                            <option value="BECED">Bachelor of Early Childhood Education</option>
                                        </optgroup>
                                        <optgroup label="Engineering">
                                            <option value="BS-AE">Bachelor of Science in Agricultural Engineering</option>
                                            <option value="BS-CE">Bachelor of Science in Civil Engineering</option>
                                            <option value="MSAE-SWRM">Master of Science in Agricultural Engineering major in Soil and Water Resource Management</option>
                                            <option value="MSAE-AM">Master of Science in Agricultural Engineering major in Agricultural Machinery</option>
                                        </optgroup>
                                        <optgroup label="Health Sciences">
                                            <option value="MD">Doctor of Medicine</option>
                                            <option value="BSN">Bachelor of Science in Nursing</option>
                                            <option value="DVM">Doctor of Veterinary Medicine</option>
                                        </optgroup>
                                        <optgroup label="Public Administration">
                                            <option value="DPA">Doctor of Public Administration</option>
                                            <option value="MPA">Master in Public Administration</option>
                                        </optgroup>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Year</label>
                                    <input type="number" 
                                           name="year" 
                                           required
                                           min="1"
                                           max="5"
                                           placeholder="Enter Year Level"
                                           class="w-full rounded-lg border-brand-100 bg-brand-50 text-brand-700 focus:border-brand-300 focus:ring focus:ring-brand-200 focus:ring-opacity-50 hover:border-brand-200 transition-colors duration-200">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Section</label>
                                    <input type="number" 
                                           name="section" 
                                           required
                                           min="1"
                                           max="10"
                                           placeholder="Enter Section Number"
                                           class="w-full rounded-lg border-brand-100 bg-brand-50 text-brand-700 focus:border-brand-300 focus:ring focus:ring-brand-200 focus:ring-opacity-50 hover:border-brand-200 transition-colors duration-200">
                                </div>

                                <!-- QR Code Info -->
                                <div class="bg-[#e3f2fd] p-4 rounded-lg">
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-[#1976d2] mt-0.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <p class="text-[#1976d2] text-sm">A QR code will be automatically generated for this student.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Buttons -->
                            <div class="sticky bottom-0 bg-white pt-4 mt-6 border-t">
                                <div class="flex justify-between">
                                    <button type="button" 
                                            onclick="closeAddStudentModal()" 
                                            class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200">
                                        Cancel
                                    </button>
                                    <button type="submit" 
                                            class="px-6 py-2 bg-brand-300 hover:bg-brand-200 text-white rounded-lg transition-colors duration-200">
                                        Create Student
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Students Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div style="max-height: 500px; overflow-y: auto;">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr class="sticky top-0 z-10 bg-white">
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-40">QR CODE</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STUDENT ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NAME</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">EMAIL</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">COURSE</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">YEAR</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SECTION</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($students as $student)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="qr-code w-20 h-20">
                                            {!! $student->qr_code !!}
                                        </div>
                                    </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $student->student_id }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div class="max-w-xs truncate" title="{{ $student->first_name }} {{ $student->last_name }}">
                                        {{ $student->first_name }} {{ $student->last_name }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div class="max-w-xs truncate" title="{{ $student->email }}">
                                        {{ $student->email }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $student->course }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $student->year }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $student->section }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('students.download-qr', $student) }}" 
                                           class="inline-flex items-center px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-xs font-medium rounded transition-colors duration-200">
                                            QR
                                        </a>
                                        <a href="{{ route('students.edit', $student) }}" 
                                           class="inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded transition-colors duration-200">
                                            Edit
                                        </a>
                                        <button onclick="openDeleteModal('{{ route('students.destroy', $student) }}')"
                                                class="inline-flex items-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded transition-colors duration-200">
                                            Delete
                                            </button>
                                    </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    @if ($students->hasPages())
                        <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
                            <div class="flex justify-between flex-1 sm:hidden">
                                @if ($students->onFirstPage())
                                    <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default rounded-md">
                                        Previous
                                    </span>
                                @else
                                    <a href="{{ $students->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-brand-700 bg-white border border-gray-300 rounded-md hover:bg-brand-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500">
                                        Previous
                                    </a>
                                @endif

                                @if ($students->hasMorePages())
                                    <a href="{{ $students->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-brand-700 bg-white border border-gray-300 rounded-md hover:bg-brand-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500">
                                        Next
                                    </a>
                                @else
                                    <span class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default rounded-md">
                                        Next
                                    </span>
                                @endif
                            </div>

                            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm text-gray-700 leading-5">
                                        Showing
                                        <span class="font-medium">{{ $students->firstItem() }}</span>
                                        to
                                        <span class="font-medium">{{ $students->lastItem() }}</span>
                                        of
                                        <span class="font-medium">{{ $students->total() }}</span>
                                        results
                                    </p>
                                </div>

                                <div>
                                    <span class="relative z-0 inline-flex shadow-sm rounded-md">
                                        {{-- Previous Page Link --}}
                                        @if ($students->onFirstPage())
                                            <span aria-disabled="true" aria-label="{{ __('pagination.previous') }}">
                                                <span class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default rounded-l-md" aria-hidden="true">
                                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                    </svg>
                                                </span>
                                            </span>
                                        @else
                                            <a href="{{ $students->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-brand-700 bg-white border border-gray-300 rounded-l-md hover:bg-brand-50 focus:z-10 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500" aria-label="{{ __('pagination.previous') }}">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                </svg>
                                            </a>
                                        @endif

                                        {{-- Pagination Elements --}}
                                        {{-- Show first page if not in first 3 pages --}}
                                        @if($students->currentPage() > 3)
                                            <a href="{{ $students->url(1) }}" class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-brand-700 bg-white border border-gray-300 hover:bg-brand-50 focus:z-10 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500">1</a>
                                            @if($students->currentPage() > 4)
                                                <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300">...</span>
                                            @endif
                                        @endif

                                        {{-- Show pages around current page --}}
                                        @foreach (range(max(1, $students->currentPage() - 2), min($students->lastPage(), $students->currentPage() + 2)) as $page)
                                            @if ($page == $students->currentPage())
                                                <span aria-current="page">
                                                    <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-white bg-brand-300 border border-brand-300 cursor-default">{{ $page }}</span>
                                                </span>
                                            @else
                                                <a href="{{ $students->url($page) }}" class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-brand-700 bg-white border border-gray-300 hover:bg-brand-50 focus:z-10 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500">{{ $page }}</a>
                                            @endif
                                        @endforeach

                                        {{-- Show last page if not in last 3 pages --}}
                                        @if($students->currentPage() < $students->lastPage() - 2)
                                            @if($students->currentPage() < $students->lastPage() - 3)
                                                <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-700 bg-white border border-gray-300">...</span>
                                            @endif
                                            <a href="{{ $students->url($students->lastPage()) }}" class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-brand-700 bg-white border border-gray-300 hover:bg-brand-50 focus:z-10 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500">{{ $students->lastPage() }}</a>
                                        @endif

                                        {{-- Next Page Link --}}
                                        @if ($students->hasMorePages())
                                            <a href="{{ $students->nextPageUrl() }}" rel="next" class="relative inline-flex items-center px-2 py-2 -ml-px text-sm font-medium text-brand-700 bg-white border border-gray-300 rounded-r-md hover:bg-brand-50 focus:z-10 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500" aria-label="{{ __('pagination.next') }}">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                                </svg>
                                            </a>
                                        @else
                                            <span aria-disabled="true" aria-label="{{ __('pagination.next') }}">
                                                <span class="relative inline-flex items-center px-2 py-2 -ml-px text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default rounded-r-md" aria-hidden="true">
                                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                                    </svg>
                                                </span>
                                            </span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </nav>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="fixed bottom-4 right-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-lg" role="alert">
    <p class="text-sm">{{ session('success') }}</p>
</div>
@endif

@if(session('error'))
<div class="fixed bottom-4 right-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg shadow-lg" role="alert">
    <p class="text-sm">{{ session('error') }}</p>
</div>
@endif

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Delete Student</h2>
                <button onclick="closeDeleteModal()" class="text-gray-400 hover:text-gray-500">
                    <span class="text-xl">×</span>
                </button>
            </div>

            <div class="mb-6">
                <p class="text-gray-700">Are you sure you want to delete this student? This action cannot be undone and will remove all associated attendance records.</p>
            </div>

            <div class="flex justify-end space-x-3">
                <button onclick="closeDeleteModal()" 
                        class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200">
                    Cancel
                </button>
                <button onclick="confirmDelete()" 
                        class="px-6 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-200">
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .qr-code svg {
        width: 100%;
        height: 100%;
    }
</style>

@push('scripts')
<script>
// Modal functions
function openAddStudentModal() {
    const modal = document.getElementById('addStudentModal');
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
}

function closeAddStudentModal() {
    const modal = document.getElementById('addStudentModal');
    if (modal) {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
}

function openBulkUploadModal() {
            const modal = document.getElementById('bulkUploadModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
                const fileInput = document.getElementById('fileInput');
                if (fileInput) {
                    fileInput.value = '';
                }
            }
        }

function closeBulkUploadModal() {
            const modal = document.getElementById('bulkUploadModal');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
}

let deleteUrl = '';

function openDeleteModal(url) {
    deleteUrl = url;
    const modal = document.getElementById('deleteModal');
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    if (modal) {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
}

function confirmDelete() {
    if (deleteUrl) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = deleteUrl;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}

// Initialize event listeners when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // File input change handler
    const fileInput = document.getElementById('fileInput');
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
                const fileName = e.target.files[0]?.name;
                const fileNameDisplay = document.getElementById('selectedFileName');
                if (fileNameDisplay) {
                    fileNameDisplay.textContent = fileName || 'No file selected';
            }
        });
    }

    // Close modals when clicking outside
    const modals = ['addStudentModal', 'bulkUploadModal', 'deleteModal'];
    modals.forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.addEventListener('click', function(e) {
        if (e.target === this) {
                    switch(modalId) {
                        case 'addStudentModal':
            closeAddStudentModal();
                            break;
                        case 'bulkUploadModal':
                            closeBulkUploadModal();
                            break;
                        case 'deleteModal':
                            closeDeleteModal();
                            break;
                    }
                }
            });
        }
    });

    // Handle add student form submission
    const addStudentForm = document.getElementById('addStudentForm');
    if (addStudentForm) {
        addStudentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('{{ route("students.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(async response => {
                let data = null;
                try {
                    data = await response.json();
                } catch (e) {
                    data = null;
                }
                if (response.status === 422 && data && data.errors) {
                    // Format validation errors
                    const errorMessages = Object.entries(data.errors)
                        .map(([field, messages]) => {
                            // Format field name for better readability
                            const fieldName = field
                                .split('_')
                                .map(word => word.charAt(0).toUpperCase() + word.slice(1))
                                .join(' ');
                            return `<strong>${fieldName}:</strong> ${messages.join(', ')}`;
                        })
                        .join('<br>');

                    Swal.fire({
                        title: 'Validation Error',
                        html: errorMessages,
                        icon: 'error',
                        confirmButtonColor: '#3085d6'
                    });
                    return;
                }
                if (data && data.status === 'duplicate_name') {
                    Swal.fire({
                        title: 'Duplicate Name Found',
                        text: data.message,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, proceed anyway',
                        cancelButtonText: 'No, cancel',
                        html: data.message
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Submit to confirm endpoint
                            fetch('{{ route("students.confirmDuplicateName") }}', {
                                method: 'POST',
                                body: formData,
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                }
                            })
                            .then(async response => {
                                if (response.ok) {
                                    data = await response.json();
                                    if (data.status === 'success') {
                                        Swal.fire({
                                            title: 'Success!',
                                            text: data.message,
                                            icon: 'success'
                                        }).then(() => {
                                            window.location.href = data.redirect;
                                        });
                                    } else {
                                        throw new Error(data.message);
                                    }
                                } else {
                                    throw new Error('Network error');
                                }
                            })
                            .catch(async error => {
                                let errorData = null;
                                if (error.response) {
                                    try {
                                        errorData = await error.response.json();
                                    } catch (e) {
                                        errorData = null;
                                    }
                                }
                                if (errorData && errorData.errors) {
                                    // Format validation errors
                                    const errorMessages = Object.entries(errorData.errors)
                                        .map(([field, messages]) => {
                                            // Format field name for better readability
                                            const fieldName = field
                                                .split('_')
                                                .map(word => word.charAt(0).toUpperCase() + word.slice(1))
                                                .join(' ');
                                            return `<strong>${fieldName}:</strong> ${messages.join(', ')}`;
                                        })
                                        .join('<br>');

                                    Swal.fire({
                                        title: 'Validation Error',
                                        html: errorMessages,
                                        icon: 'error',
                                        confirmButtonColor: '#3085d6'
                                    });
                                } else {
                                    Swal.fire({
                                        title: 'Error',
                                        text: (errorData && errorData.message) ? errorData.message : (error.message || 'An error occurred while processing your request.'),
                                        icon: 'error'
                                    });
                                }
                            });
                        }
                    });
                } else if (data && data.status === 'success') {
                    Swal.fire({
                        title: 'Success!',
                        text: data.message,
                        icon: 'success'
                    }).then(() => {
                        window.location.href = data.redirect;
                    });
                } else {
                    throw new Error(data?.message || 'An error occurred while processing your request.');
                }
            })
            .catch(async error => {
                let errorData = null;
                if (error.response) {
                    try {
                        errorData = await error.response.json();
                    } catch (e) {
                        errorData = null;
                    }
                }
                if (errorData && errorData.errors) {
                    // Format validation errors
                    const errorMessages = Object.entries(errorData.errors)
                        .map(([field, messages]) => {
                            // Format field name for better readability
                            const fieldName = field
                                .split('_')
                                .map(word => word.charAt(0).toUpperCase() + word.slice(1))
                                .join(' ');
                            return `<strong>${fieldName}:</strong> ${messages.join(', ')}`;
                        })
                        .join('<br>');

                    Swal.fire({
                        title: 'Validation Error',
                        html: errorMessages,
                        icon: 'error',
                        confirmButtonColor: '#3085d6'
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: (errorData && errorData.message) ? errorData.message : (error.message || 'An error occurred while processing your request.'),
                        icon: 'error'
                    });
                }
            });
        });
    }
});
</script>
@endpush

@endsection 