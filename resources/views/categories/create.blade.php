<x-default-layout title="Category">
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-2">
                <label for="name">Name</label>
                <input type="text" name="name" class="px-3 py-2 border border-black-600 inline-block">
            </div>
            <div class="flex flex-col gap-2">
                <a href="{{ route('categories.index') }}" class="bg-red-100 border px-3 py-2">Cancel</a>
                <button type="submit" class="bg-blue-50 border px-3 py-2">
                Add
            </button>
            </div>
        </div>    
    </form>
</x-default-layout>
