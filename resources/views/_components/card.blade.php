
  <div class="bg-white rounded-xl border border-gray-200 shadow-md hover:shadow-xl transition-shadow duration-300 p-5 max-w-[350px] m-5">
  <h2 class="text-gray-800 font-semibold text-lg mb-2">
   <a href="{{ route('show', ['id' => $data->id]) }}">{{ $data->title }}</a>
  </h2>
  <p class="text-gray-600 text-sm">{{ $data->description }}</p>
  
  <div class="flex gap-4 justify-between mt-5">
    <a class="text-black" href="{{ route('edit', ['id' => $data->id] )}}" >{{ $edit }}</a>
    <form action="{{ route('destroy',  ['id' => $data->id]) }}" method="POST">
      @csrf
      @method("DELETE")
      <button class="text-black" type="submit">Delete</button>
    </form>
  </div>
</div>
