
@props(['action'])

<form action="{{ $action }}" method="POST" class="inline">
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-md font-medium transition cursor-pointer"
        onclick="return confirm('Are you sure you want to delete this record?')"
    >
        Delete
    </button>
</form>
