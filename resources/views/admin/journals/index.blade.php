@extends('admin.layouts.app')

@section('title', 'Journal Entries')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.journals.create') }}" class="inline-block px-4 py-2 bg-gray-900 text-white text-sm rounded hover:bg-gray-800">New Journal Entry</a>
</div>

<div class="bg-white rounded-lg border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Title</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Photos</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Status</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Featured</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Order</th>
                <th class="text-right px-4 py-3 font-medium text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($journals as $journal)
                <tr>
                    <td class="px-4 py-3">{{ $journal->title }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $journal->photos_count }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-block px-2 py-0.5 text-xs rounded {{ $journal->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $journal->is_published ? 'Published' : 'Draft' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $journal->is_featured ? 'Yes' : '—' }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $journal->sort_order }}</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('admin.journals.edit', $journal) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.journals.destroy', $journal) }}" class="inline" onsubmit="return confirm('Delete this project?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-400">No journals yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
