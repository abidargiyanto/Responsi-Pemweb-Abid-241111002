<?php
// app/Http/Controllers/TaskController.php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTaskRequest; 
use App\Http\Requests\UpdateTaskRequest; 

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Terapkan Auth Middleware
    }

    public function index()
    {
        $tasks = Task::orderBy('created_at', 'desc')->get(); 
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(StoreTaskRequest $request)
    {
        Task::create($request->validated()); 
        return redirect()->route('tasks.index')
                         ->with('success', 'Tugas berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail tugas tertentu (show).
     * PERBAIKAN: Mengganti redirect ke return view('tasks.show').
     */
    public function show(Task $task)
    {
        // Pastikan Anda sudah mengaktifkan rute show di routes/web.php
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        // --- Logika Pembaruan Status Cepat (dari Dropdown Index) ---
        if ($request->has('status') && !$request->has('title') && !$request->has('description')) {
            $newStatus = $request->status;
            
            // Perbarui status dan sinkronkan is_completed
            $task->update([
                'status' => $newStatus,
                'is_completed' => ($newStatus === 'completed')
            ]);
            
            // Buat pesan sukses yang dinamis
            $statusText = match ($newStatus) {
                'in_progress' => 'Dalam Progres',
                'completed' => 'Selesai',
                default => 'Belum Mulai',
            };
            
            return redirect()->route('tasks.index')
                             ->with('success', 'Status tugas berhasil diperbarui menjadi ' . $statusText . '!');
        }

        // --- Logika Pembaruan Penuh (dari Form Edit) ---
        $validatedData = $request->validated();
        
        // Sinkronkan is_completed
        $validatedData['is_completed'] = ($validatedData['status'] === 'completed');
        
        $task->update($validatedData);

        return redirect()->route('tasks.index')
                         ->with('success', 'Tugas berhasil diperbarui!');
    }

    public function destroy(Task $task)
    {
        $task->delete(); 
        return redirect()->route('tasks.index')
                         ->with('success', 'Tugas berhasil dihapus!');
    }
}