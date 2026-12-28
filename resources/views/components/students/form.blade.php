
@props([
    'student' => null,
    'action',
    'method' => 'POST',
    'buttonText' => 'Save Student',
])

<form action="{{ $action }}" method="POST">
    @csrf

    @if ($method !== 'POST')
        @method($method)
    @endif

    <x-form-input
        name="name"
        label="Student Name"
        :value="$student?->name"
        required
    />

    <x-form-input
        name="email"
        label="Email Address"
        type="email"
        :value="$student?->email"
        required
    />

    <x-form-input
        name="phone"
        label="Phone Number"
        :value="$student?->phone"
        required
    />

    <x-form-textarea
        name="address"
        label="Address"
        :value="$student?->address"
        rows="3"
        required
    />

    <x-form-input
        name="date_of_birth"
        label="Date of Birth"
        type="date"
        :value="$student?->date_of_birth?->format('Y-m-d')"
        required
    />

    <button type="submit" class="btn btn-primary">
        {{ $buttonText }}
    </button>

    <a href="{{ route('students.index') }}" class="btn btn-secondary">
        Cancel
    </a>
</form>
