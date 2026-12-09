<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Employee Directory') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form method="GET" action="{{ route('employees.index') }}" class="flex flex-col sm:flex-row gap-4 mb-6">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Search by name, role, or email..." 
                           class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm flex-1">
                    
                    <select name="department" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>
                                {{ $dept }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                        Filter
                    </button>
                    @if(request()->hasAny(['search', 'department']))
                        <a href="{{ route('employees.index') }}" class="px-4 py-2 text-gray-600 hover:underline self-center">
                            Reset
                        </a>
                    @endif
                </form>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($employees as $employee)
                        <div class="border rounded-lg p-5 hover:shadow-md transition">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-lg font-bold text-gray-900">{{ $employee->name }}</h3>
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded bg-indigo-100 text-indigo-800">
                                    {{ $employee->department ?? 'General' }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">{{ $employee->job_title ?? 'Staff Member' }}</p>
                            <div class="text-sm text-gray-700 space-y-1">
                                <p><strong>Email:</strong> {{ $employee->email }}</p>
                                <p><strong>Phone:</strong> {{ $employee->phone ?? 'N/A' }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 col-span-3">No employees found matching your search.</p>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
