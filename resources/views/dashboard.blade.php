@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    
    {{-- Gunakan row dan col-12 untuk memastikan lebar penuh di container apapun --}}
    <div class="row mt-5"> 
        <div class="col-12"> 
            
            {{-- shadow-lg DIHAPUS, border-0 dipertahankan --}}
            <div class="card border-0 rounded-4 overflow-hidden">
                
                {{-- Card Header --}}
                <div class="card-header bg-primary text-white py-4 text-center">
                    <h1 class="mb-0 fs-3 fw-bold">Dashboard Aplikasi To-Do List</h1>
                </div>
                
                {{-- Card Body --}}
                <div class="card-body p-5 text-center">
                    
                    {{-- Pesan Selamat Datang --}}
                    <h2 class="display-5 mb-3 text-dark fw-bolder">
                        Halo, 
                        @auth
                            <span class="text-primary">{{ Auth::user()->name }}!</span>
                        @else
                            <span class="text-secondary">Pengguna!</span>
                        @endauth
                    </h2>
                    
                    <p class="lead text-muted mb-5">
                        Anda telah berhasil masuk. Kelola dan organisir tugas harian Anda dengan mudah.
                    </p>
                    
                    {{-- Area Tombol Aksi --}}
                    {{-- Batasi lebar tombol di tengah (menggunakan mx-auto) --}}
                    <div class="d-grid gap-3 col-12 col-sm-8 col-md-5 mx-auto"> 
                        
                        {{-- Tombol Utama: Ke To-Do List (shadow DIHAPUS) --}}
                        <a href="{{ route('tasks.index') }}" 
                           class="btn btn-lg btn-primary py-3 rounded-pill d-flex align-items-center justify-content-center">
                            
                           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-list-task me-3" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M10.793 4.793a1 1 0 0 1 0 1.414l-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L6 8.586l3.293-3.293a1 1 0 0 1 1.414 0z"/>
                                <path d="M2 12.5a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 0-1h-7a.5.5 0 0 0-.5.5zm11.238-3.719L13.5 8.35v-.895c0-.62-.519-1.096-1.127-.993l-.84.148c-.624.11-1.144.607-1.144 1.258v1.071c0 .546.541 1.056 1.144 1.258l.84.147c.608.103 1.127-.37 1.127-.992v-.713l.488.293A.5.5 0 0 0 14.5 10v-3a.5.5 0 0 0-.875-.38l-.487.293z"/>
                                <path d="M2 3.5a.5.5 0 0 0 .5.5h11a.5.5 0 0 0 0-1h-11a.5.5 0 0 0-.5.5zm0 4a.5.5 0 0 0 .5.5h11a.5.5 0 0 0 0-1h-11a.5.5 0 0 0-.5.5z"/>
                            </svg>
                            Daftar Tugas (To-Do List)
                        </a>
                    </div>
                </div> 
                
                <div class="card-footer bg-light border-0 text-muted p-3">
                    <small>Aplikasi tugas ini dikembangkan menggunakan Laravel dan Bootstrap.</small>
                </div>

            </div>
        </div>
    </div>
@endsection