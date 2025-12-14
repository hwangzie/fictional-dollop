<?php

use Illuminate\Support\Facades\Route;



route::get("/", \App\Livewire\Home::class)->name("home");

route::get("/about", \App\Livewire\About::class)->name("about");

route::get("/contact", \App\Livewire\Contact::class)->name("contact");

route::get("/blog", \App\Livewire\Blog::class)->name("blog");

route::get("/posts", \App\Livewire\Posts\Index::class)->name("posts");

route::get("users/{user}", App\Livewire\Users\Show::class)->name("users.show");


