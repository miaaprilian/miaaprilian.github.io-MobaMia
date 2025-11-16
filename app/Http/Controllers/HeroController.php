<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use Illuminate\Http\Request;

class HeroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $heroes = Hero::when($search, function ($query, $search){
            $query->where('nama_hero', 'like', '%' . $search . '%');
        })
           ->orderBy('id','asc')->paginate(4)->withQueryString();

        return view('hero.index',compact('heroes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $hero = new Hero();

        return view('hero.create',compact('hero'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $validate = $request->validate([
        'nama_hero'   => 'required|string|max:100|unique:heroes,nama_hero',
        'role'        => 'required|string|max:100',
        'tipe_damage' => 'required|string|max:100',
        'kesulitan'   => 'required|string|max:100',
        'skill_utama' => 'required|string|max:150',
    ]);


        Hero::create($validate);

        return to_route('hero.index')
           ->with('success','Data Hero telah berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Hero $hero)
    {
        return view('hero.show', compact('hero'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hero $hero)
    {
        return view('hero.edit', compact('hero'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hero $hero)
    {
      $validate = $request->validate([
        'nama_hero'   => 'required|string|max:100|unique:heroes,nama_hero,' . $hero->id,
        'role'        => 'required|string|max:100',
        'tipe_damage' => 'required|string|max:100',
        'kesulitan'   => 'required|string|max:100',
        'skill_utama' => 'required|string|max:150',
    ]);

    $hero->update($validate);

        return to_route('hero.index')
           ->with('success','Data Hero telah berhasil diperbaharui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hero $hero)
    {
        $hero->delete();

        return to_route('hero.index')
           ->with('success', 'Hero telah berhasil dihapus.');
    }
}
