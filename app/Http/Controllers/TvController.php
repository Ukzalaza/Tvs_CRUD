<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tv;
use Illuminate\Support\Facades\DB;

class TvController extends Controller
{
    public function index()
    {
    $tvs = Tv::all();
    return view('tvs.index', compact('tvs'));
    }

    public function create()
    {
    return view('tvs.create');
    }

    public function store(Request $request)
    {

        $tv = new Tv;
        $tv->brand = $request->input('brand');
        $tv->model = $request->input('model');
        $tv->save();

        return redirect()->route('tvs.index');
    }

    public function show($id)
{

    $tv = Tv::findOrFail($id);


    return view('tvs.read', compact('tv'));
}



public function edit($id)
{

    $tv = Tv::findOrFail($id);


    return view('tvs.edit', compact('tv'));
}



public function update(Request $request, $id)
{

    $request->validate([
        'brand' => 'required|string|max:255',
        'model' => 'required|string|max:255',
    ]);


    $tv = Tv::findOrFail($id);


    $tv->update([
        'brand' => $request->brand,
        'model' => $request->model,
    ]);

    return redirect()->route('tvs.index')->with('success', 'TV successfully updated.');
}

    public function destroy($id)
{

    $tv = Tv::findOrFail($id);

    $tv->delete();

    return redirect()->route('tvs.index')->with('success', 'TV successfully deleted.');
}



public function search()
{
    return view('tvs.search'); 
}

public function findById(Request $request)
{
    $id = $request->input('id');
    $tv = Tv::find($id);

    if (!$tv) {
        return redirect()->route('tvs.index')->with('error', 'Couldnt find any TV with that ID.');
    }

    return view('tvs.read', compact('tv'));
}


}
