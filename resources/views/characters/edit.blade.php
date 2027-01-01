<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 py-8">

        <h1 class="text-3xl font-bold mb-4">Edit Character</h1>
        <a href="{{ route('characters.index') }}" class="text-blue-500 hover:underline mb-6 inline-block">
            &larr; Go Back
        </a>

        <form method="POST" action="{{ route('characters.update', $character->id) }}" enctype="multipart/form-data"
              class="bg-white shadow-md rounded-lg p-6 space-y-4">

            @csrf
            @method('PUT')

            {{-- Name --}}
            <div>
                <label class="block font-semibold mb-1" for="name">Name:</label>
                <input type="text" name="name" id="name" value="{{ old('name', $character->name) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            {{-- Region --}}
            <div>
                <label class="block font-semibold mb-1" for="region">Region:</label>
                <input type="text" name="region" id="region" value="{{ old('region', $character->region) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            {{-- Weapon --}}
            <div>
                <label class="block font-semibold mb-1" for="weapon">Weapon:</label>
                <input type="text" name="weapon" id="weapon" value="{{ old('weapon', $character->weapon) }}"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            {{-- Element --}}
            <div>
                <label class="block font-semibold mb-1" for="element_id">Element:</label>
                <select name="element_id" id="element_id"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">-- Select an Element --</option>
                    @foreach($elements as $element)
                        <option
                            value="{{ $element->id }}" {{ old('element_id', $character->element_id) == $element->id ? 'selected' : '' }}>
                            {{ $element->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Image --}}
            <div>
                <label class="block font-semibold mb-1" for="image">Character Image:</label>

                @if($character->image)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $character->image) }}"
                             alt="{{ $character->name }}"
                             class="w-40 h-auto rounded shadow">
                    </div>
                @endif

                <input type="file" name="image" id="image" accept="image/*" class="w-full text-gray-600">
            </div>

            {{-- Added By --}}
            <div>
                <label class="block font-semibold mb-1" for="created_by">Added By:</label>
                <select name="created_by" id="created_by"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">-- Select User --</option>
                    @foreach($users as $user)
                        <option
                            value="{{ $user->id }}" {{ old('created_by', $character->created_by) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>


            {{-- Submit --}}
            <div>
                <button type="submit"
                        class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600 transition">
                    Update Character
                </button>
            </div>

        </form>
    </div>
</x-app-layout>
