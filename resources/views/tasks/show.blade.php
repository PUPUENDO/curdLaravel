@extends('layouts.app')

@section('title', 'Detalles de la Tarea')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Detalles de la Tarea</h4>
                <div>
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning btn-sm">Editar</a>
                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary btn-sm">Volver</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>ID:</strong></div>
                    <div class="col-sm-9">{{ $task->id }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Título:</strong></div>
                    <div class="col-sm-9">{{ $task->title }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Descripción:</strong></div>
                    <div class="col-sm-9">{{ $task->description ?? 'Sin descripción' }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Estado:</strong></div>
                    <div class="col-sm-9">
                        <span class="badge {{ $task->status_badge }}">
                            {{ ucfirst($task->status) }}
                        </span>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Creada:</strong></div>
                    <div class="col-sm-9">{{ $task->created_at->format('d/m/Y H:i:s') }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Actualizada:</strong></div>
                    <div class="col-sm-9">{{ $task->updated_at->format('d/m/Y H:i:s') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
