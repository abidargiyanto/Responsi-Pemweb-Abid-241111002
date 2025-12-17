@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')
    <div class="row mt-4">
        <div class="col-12">
            
            {{-- TOMBOL KEMBALI KE DASHBOARD (DIPERBARUI) --}}
            <div class="mb-3">
                {{-- Menggunakan URL spesifik yang diminta oleh pengguna --}}
                <a href="http://127.0.0.1:8000/dashboard" class="btn btn-sm btn-outline-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left me-1" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                    </svg>
                    Kembali ke Dashboard
                </a>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>Daftar Tugas</h1>
                <a href="{{ route('tasks.create') }}" class="btn btn-primary d-flex align-items-center shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-plus-lg me-2" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2z"/>
                    </svg>
                    Tambah Tugas Baru
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($tasks->isEmpty())
                <div class="alert alert-info text-center py-4 rounded-3 shadow-sm">
                    <h4 class="alert-heading">Belum Ada Tugas.</h4>
                    <p class="mb-0">Ayo mulai dengan menambahkan tugas pertama Anda!</p>
                </div>
            @else
                <ul class="list-group list-group-flush shadow rounded-3 overflow-hidden">
                    @foreach($tasks as $task)
                        @php
                            // Tentukan kelas CSS dan teks berdasarkan status
                            $status = $task->status ?? 'belum_mulai';
                            $badgeClass = match ($status) {
                                'in_progress' => 'bg-info text-dark',
                                'completed' => 'bg-success',
                                default => 'bg-secondary',
                            };
                            $statusText = match ($status) {
                                'in_progress' => 'Dalam Progres',
                                'completed' => 'Selesai',
                                default => 'Belum Mulai',
                            };
                            $listClass = $status === 'completed' ? 'list-group-item-success bg-opacity-25' : 'list-group-item-light';
                        @endphp

                        {{-- LIST ITEM TUGAS --}}
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3 {{ $listClass }}">
                            
                            {{-- Konten Tugas (Hanya Teks) --}}
                            <div class="flex-grow-1 me-3">
                                <h5 class="mb-1 d-flex align-items-center">
                                    <span class="badge {{ $badgeClass }} me-2">{{ $statusText }}</span>
                                    <span class="fs-5 {{ $status === 'completed' ? 'text-decoration-line-through text-success' : 'text-dark' }}">
                                        {{ $task->title }}
                                    </span>
                                </h5>
                                
                                @if($task->description)
                                    <p class="mb-0 small text-secondary mt-1">
                                        {{ Str::limit($task->description, 100) }}
                                    </p>
                                @endif
                            </div>

                            {{-- Area Aksi dengan Dropdown dan Tombol --}}
                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                
                                {{-- 1. DROPDOWN STATUS (Pemangkin Aksi Cepat) --}}
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                            type="button" 
                                            data-bs-toggle="dropdown" 
                                            aria-expanded="false"
                                            title="Ubah Status Cepat">
                                        {{ $statusText }}
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        @foreach (['belum_mulai', 'in_progress', 'completed'] as $option)
                                            @php
                                                $optionText = match ($option) {
                                                    'in_progress' => 'Dalam Progres',
                                                    'completed' => 'Selesai',
                                                    default => 'Belum Mulai',
                                                };
                                            @endphp
                                            <li>
                                                {{-- Form untuk mengirim status baru ke TaskController@update --}}
                                                <form action="{{ route('tasks.update', $task) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="{{ $option }}">
                                                    <button type="submit" 
                                                            class="dropdown-item {{ $status === $option ? 'active' : '' }}"
                                                            @if ($status === $option) aria-current="true" @endif>
                                                        {{ $optionText }}
                                                    </button>
                                                </form>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                
                                {{-- 2. Tombol Edit (Aksi Edit Penuh) --}}
                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-primary" title="Edit Tugas">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-fill" viewBox="0 0 16 16">
                                        <path d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm.646 6.061L9.793 2.5 3.5 8.793V11.5h2.707l6.293-6.293z"/>
                                    </svg>
                                </a>

                                {{-- 3. Tombol Hapus --}}
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus tugas ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus Tugas">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16">
                                            <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1H2.5zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5zM8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5zm3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0z"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection