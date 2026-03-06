<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Music;

class MusicController extends Controller
{
    
public function index()
{
  $music = Music::all();
return view("music-gallery", ["musics" => $music]);
}

public function create() {
return view("create-music");
}
public function store(Request $request) {
  // dd($request->all());
  Music::create($request->all());
  return redirect("/");
}

}
