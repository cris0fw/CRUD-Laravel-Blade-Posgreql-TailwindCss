<div class="flex justify-center items-center min-h-screen">
  <form action="{{ route("update", ["id" => $notes->id]) }}" method="POST" class="w-[400px] bg-white rounded-xl shadow-lg p-6 flex flex-col gap-4">
    @method("PUT")
    @csrf
    <div class="flex flex-col">
      <label class="text-gray-700 font-medium mb-1">{{ $title }}</label>
      <input
        type="text"
        placeholder="Ingrese un título"
        class="w-full border border-gray-300 text-black rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        name="title"
        value="{{ $notes->title }}"
        />

            @error('title')
            <p class="text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col">
      <label class="text-gray-700 font-medium mb-1">{{ $description }}</label>
      <textarea
        placeholder="Ingrese una descripción"
        class="w-full border text-black border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        rows="4"
        name="description"
      >{{ $notes->description }}</textarea>

          @error('description')
            <p class="text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <button
      class="bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition-colors"
    >
      {{ $button }}
    </button>
  </form>
</div>