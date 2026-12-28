
<x-layouts.app title="Course Details">

    <div class="max-w-4xl mx-auto bg-white p-6 sm:p-8 rounded-lg shadow-md border border-gray-200">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Course Details
            </h1>

            <p class="text-gray-500 mt-1">
                View complete information about this course.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm font-medium text-gray-500">Course ID</p>
                <p class="text-gray-800 font-semibold mt-1">{{ $course->id }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Course Name</p>
                <p class="text-gray-800 font-semibold mt-1">{{ $course->name }}</p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm font-medium text-gray-500">Description</p>
                <p class="text-gray-800 mt-1">{{ $course->description }}</p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Duration</p>
                <p class="text-gray-800 font-semibold mt-1">
                    {{ $course->duration_weeks }} weeks
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Fee</p>
                <p class="text-gray-800 font-semibold mt-1">
                    {{ number_format($course->fee, 2) }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Difficulty</p>
                <p class="text-gray-800 font-semibold mt-1">
                    {{ $course->difficulty }}
                </p>
            </div>

            <div>
                <p class="text-sm font-medium text-gray-500">Status</p>

                @if ($course->is_active)
                    <span class="inline-block mt-1 px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">
                        Active
                    </span>
                @else
                    <span class="inline-block mt-1 px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-700">
                        Inactive
                    </span>
                @endif
            </div>

        </div>

        <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-200">

            <a href="{{ route('courses.edit', $course) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-md font-medium text-center transition">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-5 py-2 rounded-md font-medium text-center transition">
                Back to Courses
            </a>

        </div>

    </div>

</x-layouts.app>
