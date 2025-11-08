@if ($message = Session::get('success'))
   <div class="fixed  top-5 left-1/2 transform -translate-x-1/2 bg-green-500 text-white px-4 py-2 rounded-md shadow-lg">
  <span>{{$message}}</span>
</div>
@endif

@if ($message = Session::get('danger'))
   <div class="fixed  top-5 left-1/2 transform -translate-x-1/2 bg-red-500 text-white px-4 py-2 rounded-md shadow-lg">
  <span>{{$message}}</span>
</div>
@endif
