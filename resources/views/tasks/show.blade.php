@extends('layouts.app')

@section('title', 'Detail Tugas: ' . $task->title)

@section('content')
    
    {{-- MENGHILANGKAN justify-content-center dan MENGGUNAKAN col-12 --}}
    <div class="row mt-4">
        <div class="col-12">
            
            <div class="card shadow-lg border-0 rounded-4">
                
                {{-- Card Header --}}
                <div class="card-header bg-secondary text-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="mb-0 fs-4 fw-bold">Detail Tugas</h2>
                    
                    {{-- Tombol Aksi di Header --}}
                    <div class="d-flex gap-2">
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-light">
                             <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil me-1" viewBox="0 0 16 16">
                                <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.105L5.19 14.854a.5.5 0 0 1-.3.146h-1a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .146-.3l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4.939 8.768l.217.217 5.864-5.864zM4 11.5l1.5-1.5 5 5-1.5 1.5H4v-5z"/>
                            </svg>
                            Edit
                        </a>
                        <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-list-task me-1" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M10.793 4.793a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L6 8.586l3.293-3.293a1 1 0 0 1 1.414 0z"/>
                                <path d="M2 12.5a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 0-1h-7a.5.5 0 0 0-.5.5zm11.238-3.719L13.5 8.35v-.895c0-.62-.519-1.096-1.127-.993l-.84.148c-.624.11-1.144.607-1.144 1.258v1.071c0 .546.541 1.056 1.144 1.258l.84.147c.608.103 1.127-.37 1.127-.992v-.713l.488.293A.5.5 0 0 0 14.5 10v-3a.5.5 0 0 0-.875-.38l-.487.293z"/>
                                <path d="M2 3.5a.5.5 0 0 0 .5.5h11a.5.5 0 0 0 0-1h-11a.5.5 0 0 0-.5.5zm0 4a.5.5 0 0 0 .5.5h11a.5.5 0 0 0 0-1h-11a.5.5 0 0 0-.5.5z"/>
                            </svg>
                            Kembali ke Daftar
                        </a>
                    </div>
                </div>
                
                {{-- Card Body --}}
                <div class="card-body p-4">
                    
                    <h3 class="mb-3 text-primary fw-bold">{{ $task->title }}</h3>
                    
                    <dl class="row">
                        <dt class="col-sm-3">Status</dt>
                        <dd class="col-sm-9">
                            @php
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
                            @endphp
                            <span class="badge {{ $badgeClass }} fs-6">{{ $statusText }}</span>
                        </dd>

                        <dt class="col-sm-3">Deskripsi</dt>
                        <dd class="col-sm-9 text-wrap">
                            {{ $task->description ?: '-' }}
                        </dd>
                        
                        <dt class="col-sm-3">Dibuat Pada</dt>
                        <dd class="col-sm-9">{{ $task->created_at->format('d M Y, H:i') }}</dd>
                        
                        <dt class="col-sm-3">Terakhir Diperbarui</dt>
                        <dd class="col-sm-9">{{ $task->updated_at->format('d M Y, H:i') }}</dd>
                        
                    </dl>
                    
                </div>
            </div>
            
        </div>
    </div>
@endsection