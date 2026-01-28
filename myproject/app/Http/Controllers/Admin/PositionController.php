<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index() { return view('admin.positions.index',['positions'=>Position::all()]); }
    public function create() { return view('admin.positions.create'); }
    public function store(Request $request) { Position::create($request->all()); return redirect()->route('positions.index'); }
    public function edit(Position $position) { return view('admin.positions.edit', compact('position')); }
    public function update(Request $request, Position $position) { $position->update($request->all()); return redirect()->route('positions.index'); }
    public function destroy(Position $position) { $position->delete(); return redirect()->route('positions.index'); }
}
