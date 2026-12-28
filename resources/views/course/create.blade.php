
<x-layouts.app title="Create Course">

    <div class="max-w-3xl mx-auto bg-white p-6 sm:p-8 rounded-lg shadow-md border border-gray-200">

        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Create New Course
        </h1>

        <p class="text-gray-500 mb-6">
            Enter the course details below.
        </p>

        <x-courses.form
            :action="route('courses.store')"
            buttonText="Create Course"
        />

    </div>

</x-layouts.app>
