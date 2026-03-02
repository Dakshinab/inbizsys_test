<div class="bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-4">Suppliers List</h1>

    <table class="min-w-full bg-gray-100">
        <thead class="bg-gray-200">
            <tr>
                <th class="py-2 px-4">ID</th>
                <th class="py-2 px-4">Name</th>
                <th class="py-2 px-4">Email</th>
                <th class="py-2 px-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($suppliers as $supplier)
            <tr class="border-b">
                <td class="py-2 px-4">{{ $supplier->id }}</td>
                <td class="py-2 px-4">{{ $supplier->name }}</td>
                <td class="py-2 px-4">{{ $supplier->email }}</td>
                <td class="py-2 px-4">
                    <button wire:click="edit({{ $supplier->id }})" class="text-blue-500">Edit</button>
                    <button wire:click="delete({{ $supplier->id }})" class="text-red-500">Delete</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $suppliers->links() }}
</div>