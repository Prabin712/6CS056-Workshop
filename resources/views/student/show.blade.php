
<x-layouts.app title="Student Details">

    <div class="max-w-4xl mx-auto bg-white p-6 sm:p-8 rounded-lg shadow-md border border-gray-200">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Student Details
            </h1>

            <p class="text-gray-500 mt-1">
                View complete information about this student.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm font-medium text-gray-500">Student ID</p>
                <p class="text-gray-800 font-semibold mt-1">{{ $student->id }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Student Name</p>
                <p class="text-gray-800 font-semibold mt-1">{{ $student->name }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Email Address</p>
                <p class="text-gray-800 mt-1">{{ $student->email }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Phone Number</p>
                <p class="text-gray-800 mt-1">{{ $student->phone }}</p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm font-medium text-gray-500">Address</p>
                <p class="text-gray-800 mt-1">{{ $student->address }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Date of Birth</p>
                <p class="text-gray-800 font-semibold mt-1">
                    {{ $student->date_of_birth->format('d M Y') }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Age</p>
                <p class="text-gray-800 font-semibold mt-1">
                    {{ $student->age }} years
                </p>
            </div>

        </div>

        <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-200">

            <a href="{{ route('students.edit', $student) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-md font-medium text-center transition">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2 rounded-md font-medium text-center transition">
                Back to Students
            </a>

        </div>

    </div>

</x-layouts.app>
