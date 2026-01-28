<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index() { return view('admin.attendances.index',['attendances'=>Attendance::all()]); }
    public function store(Request $request) { Attendance::create($request->all()); return redirect()->back(); }
    public function update(Request $request, Attendance $attendance) { $attendance->update($request->all()); return redirect()->back(); }
    public function destroy(Attendance $attendance) { $attendance->delete(); return redirect()->back(); }
}
