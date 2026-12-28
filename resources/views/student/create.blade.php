
<x-layouts.app title="Register Student">

    <div class="max-w-3xl mx-auto bg-white p-6 sm:p-8 rounded-lg shadow-md border border-gray-200">

        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Register New Student
        </h1>

        <p class="text-gray-500 mb-6">
            Enter the student's details below.
        </p>

        <x-students.form
            :action="route('students.store')"
            buttonText="Register Student"
        />

    </div>

</x-layouts.app>
