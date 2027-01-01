```blade
<x-app-layout>
    <div class="pl-4 pr-4 flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Characters List</h1>

        @auth
            @if(in_array(Auth::user()->role?->name, ['Admin', 'User']))
                <a href="{{ route('characters.create') }}"
                   class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-400">
                    Add Character
                </a>
            @endif
        @endauth
    </div>

    <div class="mb-6 flex flex-col md:flex-row md:items-center md:space-x-4 space-y-2 md:space-y-0">
        <form method="GET" action="{{ route('characters.index') }}"
              class="flex flex-col md:flex-row md:items-center md:space-x-2 space-y-2 md:space-y-0 w-full px-4">

            {{-- Search --}}
            <input type="text" name="search"
                   placeholder="Search Characters..."
                   value="{{ request('search') }}"
                   class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 flex-1">

            {{-- Element Filter --}}
            <select name="element_id"
                    class="border border-gray-300 rounded pr-10 pl-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">All Elements</option>

                @foreach($elements as $element)
                    <option value="{{ $element->id }}"
                        {{ request('element_id') == $element->id ? 'selected' : '' }}>
                        {{ $element->name }}
                    </option>
                @endforeach
            </select>

            {{-- Submit --}}
            <button type="submit"
                    class="bg-gray-600 text-white px-8 py-2 rounded hover:bg-gray-400 transition">
                Filter
            </button>
        </form>
    </div>

    {{-- Not Found Message --}}
    @if($characters->isEmpty())
        <div class="text-center text-gray-500 mt-6">
            No Characters found matching your search or filters.
        </div>
    @endif

    {{-- Characters Grid --}}
    <div class="grid gap-6 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($characters as $character)

            <div class="bg-white rounded-lg shadow p-4 flex flex-col md:flex-row items-start md:items-center h-full">

                {{-- Image --}}
                <div class="w-full md:w-1/3 flex-shrink-0 mb-4 md:mb-0">
                    @if ($character->image)
                        <img
                            src="{{ asset('storage/' . $character->image) }}"
                            alt="{{ $character->name }}"
                            class="w-full aspect-[1.41] object-cover rounded"
                        >
                    @else
                        <div class="w-full aspect-[1.41] bg-gray-200 flex items-center justify-center rounded">
                            <span class="text-gray-500">No image</span>
                        </div>
                    @endif
                </div>

                {{-- Character Information --}}
                <div class="flex-1 md:pl-6 flex flex-col justify-between h-full">

                    <div>
                        <h2 class="text-xl font-semibold mb-2">
                            {{ $character->name }}
                        </h2>

                        <p class="text-gray-600 mb-1">
                            Element: {{ $character->element?->name ?? 'Unknown' }}
                        </p>

                        {{-- Created By --}}
                        <p class="text-gray-500 text-sm mb-1">
                            Created by: {{ $character->creator?->name ?? 'Unknown' }}
                        </p>
                    </div>

                    {{-- Buttons --}}
                    <div class="flex flex-wrap gap-2 mt-4">

                        {{-- View: Everyone --}}
                        <a href="{{ route('characters.show', $character) }}"
                           class="bg-blue-400 text-white px-3 py-1 rounded hover:bg-blue-300">
                            View
                        </a>

                        @auth
                            {{-- Edit: Admin or Original Creator --}}
                            @if(Auth::user()->role?->name === 'Admin' ||
                                Auth::id() === $character->created_by)

                                <a href="{{ route('characters.edit', $character) }}"
                                   class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-400">
                                    Edit
                                </a>

                            @endif
                        @endauth

                        {{-- Delete Button --}}
                        @auth
                            @if(Auth::user()->role?->name === 'Admin' ||
                                Auth::id() === $character->created_by)

                                <form action="{{ route('characters.destroy', $character->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this character?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">
                                        Delete
                                    </button>
                                </form>

                            @endif
                        @endauth
                    </div>


                </div>
            </div>

        @endforeach
    </div>
</x-app-layout>
```
