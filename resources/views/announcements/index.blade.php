<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Company Notice Board') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Post an Announcement</h3>
                <form method="POST" action="{{ route('announcements.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Title</label>
                            <input type="text" name="title" required value="{{ old('title') }}"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Category</label>
                            <select name="category" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="General">General</option>
                                <option value="IT Notice">IT Notice</option>
                                <option value="HR Update">HR Update</option>
                                <option value="Urgent">Urgent</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Message</label>
                        <textarea name="body" rows="3" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('body') }}</textarea>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_pinned" value="1" class="rounded border-gray-300 text-indigo-600">
                            <span class="ml-2 text-sm text-gray-600">Pin to top</span>
                        </label>
                       <button type="submit" style="background-color: #4f46e5; color: #ffffff;" class="bg-indigo-600 text-white font-semibold px-4 py-2 rounded-md hover:bg-indigo-700">
    Publish Notice
</button>

                    </div>
                </form>
            </div>

            <div class="space-y-4">
                @forelse($announcements as $announcement)
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 border-l-4 {{ $announcement->is_pinned ? 'border-indigo-600' : 'border-gray-300' }}">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    @if($announcement->is_pinned)
                                        <span class="text-xs font-bold uppercase px-2 py-0.5 bg-indigo-100 text-indigo-800 rounded">Pinned</span>
                                    @endif
                                    <span class="text-xs font-semibold px-2 py-0.5 bg-gray-100 text-gray-700 rounded">{{ $announcement->category }}</span>
                                    <span class="text-xs text-gray-500">{{ $announcement->created_at->diffForHumans() }}</span>
                                </div>
                                <h4 class="text-lg font-bold text-gray-900">{{ $announcement->title }}</h4>
                                <p class="text-xs text-gray-500 mb-3">Posted by {{ $announcement->user->name }} ({{ $announcement->user->department ?? 'Staff' }})</p>
                            </div>

                            @if($announcement->user_id === Auth::id())
                                <form method="POST" action="{{ route('announcements.destroy', $announcement) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-600 hover:underline">Delete</button>
                                </form>
                            @endif
                        </div>
                        <p class="text-gray-700 whitespace-pre-line">{{ $announcement->body }}</p>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-6">No announcements posted yet.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
