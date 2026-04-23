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
                    <th class="py-3 px-6">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                <tr class="border-b">
                    <td class="py-3 px-6">{{ $loop->iteration }}</td>
                    <td class="py-3 px-6">{{ $category->name }}</td>
                    <td class="py-3 px-6">
                        <a href="{{ route('categories.show', $category->id) }}" class="bg-blue-50 border p-2 inline-block">Detail</a>
                        <a href="{{ route('categories.edit', $category->id) }}" class="bg-green-50 border p-2 inline-block">Edit</a>
                        <form method="POST" action="{{ route('categories.destroy', $category->id) }}">
                            @method('DELETE')
                            @csrf
                            <button type="submit" class="bg-red-50 border p-2">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-default-layout>
