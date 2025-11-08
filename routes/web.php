<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotesController;

Route::get("/notes", [NotesController::class, "getAllNotes"])->name("notes");
Route::get("/notes/create", [NotesController::class, "create"])->name("postNotes");
Route::post("/notes/store", [NotesController::class, "createNote"])->name("store");
Route::get("/notes/edit/{id}", [NotesController::class, "edit"])->name("edit");
Route::put("/notes/update/{id}", [NotesController::class, "update"])->name("update");
Route::get("/notes/show/{id}", [NotesController::class, "show"])->name("show");
Route::delete("/notes/destroy/{id}", [NotesController::class, "destroy"])->name("destroy");

