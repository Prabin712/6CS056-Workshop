
<x-layouts.app title="Edit Student">

    <div class="max-w-3xl mx-auto bg-white p-6 sm:p-8 rounded-lg shadow-md border border-gray-200">

        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Edit Student
        </h1>

        <p class="text-gray-500 mb-6">
            Update the student's information below.
        </p>

        <x-students.form
            :student="$student"
            :action="route('students.update', $student)"
            method="PUT"
            buttonText="Update Student"
        />

    </div>

</x-layouts.app>
