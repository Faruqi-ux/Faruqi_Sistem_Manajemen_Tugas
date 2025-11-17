<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'deadline' => 'required|date'
        ]);

        Task::create($request->all());

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan!');
    }
}
