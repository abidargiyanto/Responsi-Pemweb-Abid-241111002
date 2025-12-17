@extends('layouts.app')

@section('title', 'Edit Tugas')

{{-- Perhatikan: Konten utama di layout Anda (layouts/app.blade.php) menggunakan container atau container-fluid.
     Ini akan mengisi lebar maksimum yang diizinkan oleh container tersebut. --}}

@section('content')
    
    {{-- Menggunakan row tanpa justify-content-center dan langsung col-12 --}}
    <div class="row mt-4">
        <div class="col-12"> 
            
            <div class="card shadow-lg border-0 rounded-4">
                
                {{-- Card Header --}}
                <div class="card-header bg-primary text-white py-3">
                    <h2 class="mb-0 fs-4 fw-bold">Edit Tugas: {{ $task->title }}</h2>
                </div>
                
                {{-- Card Body (Form) --}}
                <div class="card-body p-4">
                    
                    <form action="{{ route('tasks.update', $task) }}" method="POST">
                        @csrf
                        @method('PUT') 
                        
                        {{-- Field Judul Tugas --}}
                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">Judul Tugas <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   id="title" 
                                   name="title" 
                                   value="{{ old('title', $task->title) }}" 
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        {{-- Field Deskripsi --}}
                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">Deskripsi (Opsional)</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="4">{{ old('description', $task->description) }}</textarea>
                             @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        {{-- Dropdown Status 3 Tahap --}}
                        <div class="mb-4">
                            <label for="status" class="form-label fw-bold">Status Tugas <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                @foreach (['belum_mulai', 'in_progress', 'completed'] as $option)
                                    <option value="{{ $option }}" 
                                            {{ old('status', $task->status) == $option ? 'selected' : '' }}>
                                        {{ match ($option) {
                                            'in_progress' => 'Dalam Progres',
                                            'completed' => 'Selesai',
                                            default => 'Belum Mulai',
                                        } }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        {{-- Tombol Aksi --}}
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left me-1" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                                </svg>
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-save-fill me-1" viewBox="0 0 16 16">
                                    <path d="M8.5 1.5A1.5 1.5 0 0 1 10 0h4a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h4a1.5 1.5 0 0 1 1.5 1.5v4a.5.5 0 0 0 1 0v-4z"/>
                                </svg>
                                Update Tugas
                            </button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
@endsection