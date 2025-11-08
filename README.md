### Parametros dinamicos

---

```php
use App\Http\Controllers\NotesController;

Route::get("/product/{id}", [NotesController::class, "getByProductId"])->name("productId");
```

---

Generamos un nuevo controlador:

---

```cmd
php artisan make:controller NotesController

```

---

Ahora generamos un nuevo modelo

---

```cmd
php artisan make:model Note --migration

```

---

Luego establecemos una nueva conexion a la base de datos

---

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=dbshopelectric
DB_USERNAME=postgres
DB_PASSWORD=

```

---

En mi migracion de create notes o Notes pondre lo siguiente:

---

```php
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->title();
            $table->description();
            $table->timestamps();
        });
    }
```

---

Ahora en el modelo colocaremos los datos o valores que van a ser cumplimentables

---

```php

class Note extends Model
{
   protected $fillable = ["title", "description"];
}

```

---

Toca migrar el contenido

---

```env

php artisan migrate

```

---

En mi controlador pondre lo siguiente:

---

```php
  public function getByProductId($id) {
        return view("note.index", compact("id"));
    }

```

---

En las vistas tendre que crear en views/note/index.blade.php

---

```html
<h1>El valor es {{ $id }}</h1>
```

---

Y tendriamos que ir a http:localhost:8000/note/elvalor

#ACLARACION!
Cabe destacar que el orden de las rutas si importa como ser en este caso php leeria el primero pero no el segundo

---

```php
use App\Http\Controllers\NotesController;

Route::get("/product/{id}", [NotesController::class, "getByProductId"])->name("productId");
Route::get("/product/70", [NotesController::class, "functionExample"])->name("example");
```

---

Primero deberia ser la segunda y luego la primera

### Pasar parametros de padre e hijo en componentes

Como en react ejemplo podemos hacer esto data={note.id} en laravel es asi

---

```php

@foreach ($notes as $note)
    @component('_components.card', ['data' => $note])
    @slot("edit", "Editar")
    @endcomponent
@endforeach

```

---

Y en el componente recibimos ese parametro:

---

```php

<div class="bg-white rounded-xl border border-gray-200 shadow-md hover:shadow-xl transition-shadow duration-300 p-5 max-w-[350px] m-5">
  <h2 class="text-gray-800 font-semibold text-lg mb-2">{{ $data->title }}</h2>
  <p class="text-gray-600 text-sm">{{ $data->description }}</p>

  <div>
    <a class="text-black" href="{{route("edit", ['id' => $data->id])}}" >{{ $edit }}</a>
  <a href="#" class="text-black">Eliminar</a>
  </div>
</div>

```

---

Segundo ejemplo:

---

```php

@component('_components.formEdit', ["notes" => $notes])
    @slot('title', "Titulo")
    @slot('description', "Descripcion de la tarea")
    @slot('button', "Editar tarea")
@endcomponent

```

---

Y en mi componente formEdit lo recibo

---

```html
<input
    type="text"
    placeholder="Ingrese un título"
    class="w-full border border-gray-300 text-black rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
    name="title"
    value="{{ $notes->title }}"
/>

<textarea
    placeholder="Ingrese una descripción"
    class="w-full border text-black border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
    rows="4"
    name="description"
>
{{ $notes->description }}</textarea
>
```

---

# CRUD

## Get

En las rutas lo pondre asi:

---

```php
Route::get("/notes", [NotesController::class, "getAllNotes"])->name("notes");
```

---

En el controlador

---

```php
 public function getAllNotes(){
        $notes = Note::all();
        return view("notes.index", compact("notes"));
    }
```

---

Recorro mis notas

---

```php
 @foreach ($notes as $note)
    @component('_components.card', ['data' => $note])
    @slot("edit", "Editar")
    @endcomponent
@endforeach
```

---

Y en mi componente card mostrare lo siguiente:

---

```html
<div
    class="bg-white rounded-xl border border-gray-200 shadow-md hover:shadow-xl transition-shadow duration-300 p-5 max-w-[350px] m-5"
>
    <h2 class="text-gray-800 font-semibold text-lg mb-2">{{ $data->title }}</h2>
    <p class="text-gray-600 text-sm">{{ $data->description }}</p>
</div>
```

---

## Post

En mi rutas colocare lo siguiente:

---

```php
Route::get("/notes/create", [NotesController::class, "create"])->name("postNotes");
Route::post("/notes/store", [NotesController::class, "createNote"])->name("store");
```

---

En mi controlador:

---

```php
public function create(){
        return view("notes.formNotes");
    }

    public function createNote(Request $request){
        $data = new Note;

        $data->title = $request->title;
        $data->description = $request->description;
        $data->save();

        // FORMA MAS LIMPIA SI TENEMOS EL FILLABLE
        Note::create([
           "title" => $request->title,
          "description" => $request->description
        ])

        return redirect()->route("notes");
    }

```

---

Creo la vista formNotes

---

```php
@extends('layouts.root')
@section("title", "crear formulario")
@section('content')
    @component('_components.form')
        @slot('title', "Titulo")
        @slot('description', "Descripcion de la tarea")
        @slot('button', "Guardar tarea")
    @endcomponent
@endsection

```

---

Y luego el componente de crear formulario

---

```php

<div class="flex justify-center items-center min-h-screen">
  <form action="{{ route("store") }}" method="POST" class="w-[400px] bg-white rounded-xl shadow-lg p-6 flex flex-col gap-4">
    @csrf
    <div class="flex flex-col">
      <label class="text-gray-700 font-medium mb-1">{{ $title }}</label>
      <input
        type="text"
        placeholder="Ingrese un título"
        class="w-full border border-gray-300 text-black rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        name="title"
        />
    </div>

    <div class="flex flex-col">
      <label class="text-gray-700 font-medium mb-1">{{ $description }}</label>
      <textarea
        placeholder="Ingrese una descripción"
        class="w-full border text-black border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        rows="4"
        name="description"
      ></textarea>
    </div>

    <button
      class="bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition-colors"
    >
      {{ $button }}
    </button>
  </form>
</div>

```

---

## Put

-La ruta sera esta

---

```php
Route::get("/notes/edit/{id}", [NotesController::class, "edit"])->name("edit");
Route::put("/notes/update/{id}", [NotesController::class, "update"])->name("update");

```

---

-En mi controlador quedaria asi

---

```php
    public function edit($id){
        $notes = Note::findOrFail($id);
        return view("notes.edit",compact("notes"));
    }

    public function update(Request $request, $id){
        $note = Note::findOrFail($id);

        $note->title = $request->title;
        $note->description = $request->description;

        $note->save();

        return redirect()->route("notes");
    }

```

---

Y mis vistas index.blade.php

---

```php
@foreach ($notes as $note)
    @component('_components.card', ['data' => $note])
    @slot("edit", "Editar")
    @endcomponent
@endforeach

```

---

card.blade.php

---

```php
<div class="bg-white rounded-xl border border-gray-200 shadow-md hover:shadow-xl transition-shadow duration-300 p-5 max-w-[350px] m-5">
  <h2 class="text-gray-800 font-semibold text-lg mb-2">{{ $data->title }}</h2>
  <p class="text-gray-600 text-sm">{{ $data->description }}</p>

  <div>
    <a class="text-black" href="{{route("edit", ['id' => $data->id])}}" >{{ $edit }}</a>
  <a href="#" class="text-black">Eliminar</a>
  </div>
</div>
```

---

edit.blade.php

---

```php
@extends('layouts.root')
@section("title", "editar notas")
@section('content')
    @component('_components.formEdit', ["notes" => $notes])
        @slot('title', "Titulo")
        @slot('description', "Descripcion de la tarea")
        @slot('button', "Editar tarea")
    @endcomponent
@endsection

```

---

formEdit.blade.php

---

```php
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
    </div>

    <div class="flex flex-col">
      <label class="text-gray-700 font-medium mb-1">{{ $description }}</label>
      <textarea
        placeholder="Ingrese una descripción"
        class="w-full border text-black border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        rows="4"
        name="description"
      >{{ $notes->description }}</textarea>
    </div>

    <button
      class="bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition-colors"
    >
      {{ $button }}
    </button>
  </form>
</div>

```

---

## Get by Id

-En mis rutas tendre algo asi

---

```php
Route::get("/notes/show/{id}", [NotesController::class, "show"])->name("show");

```

---

-En mi controlador voy a tener algo asi

---

```php
    public function show($id){
        $note = Note::findOrFail($id);
        return view("notes.show", compact("note"));
    }

```

---

-En mis vistas de index.blade.php

---

```php
@foreach ($notes as $note)
    @component('_components.card', ['data' => $note])
    @slot("edit", "Editar")
    @endcomponent
@endforeach

```

---

-En mi card.blade.php

---

```php
<div class="bg-white rounded-xl border border-gray-200 shadow-md hover:shadow-xl transition-shadow duration-300 p-5 max-w-[350px] m-5">
  <h2 class="text-gray-800 font-semibold text-lg mb-2">
   <a href="{{ route('show', ['id' => $data->id]) }}">{{ $data->title }}</a>
  </h2>
  <p class="text-gray-600 text-sm">{{ $data->description }}</p>

  <div>
    <a class="text-black" href="{{ route('edit', ['id' => $data->id] )}}" >{{ $edit }}</a>
  <a href="#" class="text-black">Eliminar</a>
  </div>
</div>

```

---

-Y por ultimo show.blade.php

---

```php
@extends('layouts.root')
@section("title", "show note")
@section('content')
    <h1>{{$note->title}}</h1>
    <p>{{$note->description}}</p>
@endsection

```

---

# Delete

-   En la ruta colocare lo siguiente

---

```php
Route::delete("/notes/destroy/{id}", [NotesController::class, "destroy"])->name("destroy");

```

---

-   En mi controlador pondre lo siguiente

---

```php
    public function destroy($id):RedirectResponse{
        $note = Note::findOrFail($id);
        $note->delete();

        return redirect()->route("notes")->with("danger", 'Note deleted correctly');
    }

```

---

-Y ahora mostrare las vistas index.blade.php

---

```php
  @foreach ($notes as $note)
     @component('_components.card', ['data' => $note])
    @slot("edit", "Editar")
    @endcomponent
@endforeach

```

---

Vista card.blade.php especificamos un form y tambien necesita @method("DELETE")

---

```php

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


```

---

# Tipados de retorno

-   Tambien podemos especificar en laravel el tipo de retorno de las funciones

---

```php
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

public function getAllNotes():View{
        $notes = Note::all();
        return view("notes.index", compact("notes"));
    }

    public function create(): View{
        return view("notes.formNotes");
    }

    public function createNote(Request $request):RedirectResponse{
        $data = new Note;

        $data->title = $request->title;
        $data->description = $request->description;
        $data->save();
        return redirect()->route("notes");
    }

    public function edit($id):View{
        $notes = Note::findOrFail($id);
        return view("notes.edit",compact("notes"));
    }

    public function update(Request $request, $id):RedirectResponse{
        $note = Note::findOrFail($id);

        $note->title = $request->title;
        $note->description = $request->description;

        $note->save();

        return redirect()->route("note");
    }

    public function show($id):View{
        $note = Note::findOrFail($id);
        return view("notes.show", compact("note"));
    }

    public function destroy($id):RedirectResponse{
        $note = Note::findOrFail($id);
        $note->delete();

        return redirect()->route("notes");
    }

```

---

# Validaciones y Custom request

-Lo primero que vamos hacer es crear una custom request

---

```cmd

php artisan make:request NoteRequest

```

---

Se va a generar una nueva carpeta en App/Http/Request/NoteRequest

---

```php

  public function authorize(): bool
    {
     return true; //Si le damos a true significa que el sistema siempre va a autorizar
    }

 public function rules(): array
    {
        return [
            'title' => 'required|max:20|min:5',
            'description' => 'required|max:255|min:5'
        ];
    }
```

---

Y luego lo importamos en el controlador y cada vez que queramos usarlo simplemente colocamos esto NoteRequest

---

```php

use App\Http\Requests\NoteRequest;

    public function createNote(NoteRequest $request):RedirectResponse{
        $data = new Note;

        $data->title = $request->title;
        $data->description = $request->description;
        $data->save();
        return redirect()->route("notes");
    }

```

---

# Gestion de errores y mensajes de session

-   Para msotrar errores vamos a ingresar a cualquier formulario: abajo del campo

---

```php

    <div class="flex flex-col">
      <label class="text-gray-700 font-medium mb-1">{{ $title }}</label>
      <input
        type="text"
        placeholder="Ingrese un título"
        class="w-full border border-gray-300 text-black rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        name="title"
        />

        @error('title')
            <p class="text-red-500">{{ $message }}</p>
        @enderror
    </div>

```

---

# Pintar mensajes a traves de sessiones

-Por ejemplo cuando creo una nota quiero lanzar un mensaje arriba diciendo "se creo la nota correctamente"

Voy a crear un partials

---

```php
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


```

---

-Luego lo conoco en el layouts/root.blade.php

---

```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
       @vite('resources/css/app.css')
</head>
<body>
    @include('layouts._partials.navbar')
    @include("layouts._partials.message")
    <div class="container mx-auto">
        @yield('content')
    </div>
</body>
</html>

```

---

Y por ultimo en el controlador tengo que poner with

---

```php
// Cuando creas la nota
return redirect()->route("notes")->with('success', "Note created correctly");

return redirect()->route("notes")->with("danger", 'Note deleted correctly');

```

---

# Rutas y controladores resources

-Resoucers representa un conjunto de rutas

---

```php
use App\Http\Controllers\NotesControllerFull;
Route::resource('/notes', PostController::class)

```

---

Mostrar todas las rutas que existen en el proyecto

---

```cmd

php artisan route::list

```

---

Hacemos el controlador para el Post

---

```cmd

php artisan make:controller NotesControllerFull --resource

```

---
