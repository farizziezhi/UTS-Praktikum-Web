<x-default-layout title="Category">
    <div class="flex">
        <a href="{{ route('categories.create') }}" class="bg-green-600 border px-3 py-2 text-white">Add Category</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead>
                <tr class="border-b">
                    <th class="py-3 px-6">#</th>
                    <th class="py-3 px-6">Name</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b">
                    <td class="py-3 px-6">{{ $category->$id }}</td>
                    <td class="py-3 px-6">{{ $category->name }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-default-layout>
