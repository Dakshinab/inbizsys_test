<?php

use Illuminate\Support\Facades\Route;
use App\Http\Livewire\Suppliers;

Route::get('/', fn () => redirect()->route('suppliers'));

Route::get('/suppliers', Suppliers::class)->name('suppliers');