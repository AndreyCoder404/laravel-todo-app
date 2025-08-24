@extends('layouts.app')

@section('title', 'Мои задачи')

@section('content')
<div class="row">
    <div class="col-md-8">
        <h2>Мои задачи</h2>
        
        @forelse($todos as $todo)
            <div class="card todo-card mb-3 {{ $todo->completed ? 'border-success' : '' }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1 {{ $todo->completed ? 'completed' : '' }}">
                            <h5 class="card-title">{{ $todo->title }}</h5>
                            @if($todo->description)
                                <p class="card-text">{{ $todo->description }}</p>
                            @endif
                            <small class="text-muted">
                                Создано: {{ $todo->created_at->format('d.m.Y H:i') }}
                            </small>
                        </div>
                        
                        <div class="btn-group ms-3">
                            <form action="{{ route('todos.toggle', $todo) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $todo->completed ? 'btn-warning' : 'btn-success' }}">
                                    {{ $todo->completed ? 'Отменить' : 'Выполнить' }}
                                </button>
                            </form>
                            
                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                    data-bs-toggle="modal" data-bs-target="#editModal{{ $todo->id }}">
                                Редактировать
                            </button>
                            
                            <form action="{{ route('todos.destroy', $todo) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                        onclick="return confirm('Удалить эту задачу?')">
                                    Удалить
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal для редактирования -->
            <div class="modal fade" id="editModal{{ $todo->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('todos.update', $todo) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Редактировать задачу</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="title{{ $todo->id }}" class="form-label">Название</label>
                                    <input type="text" class="form-control" id="title{{ $todo->id }}" 
                                           name="title" value="{{ $todo->title }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="description{{ $todo->id }}" class="form-label">Описание</label>
                                    <textarea class="form-control" id="description{{ $todo->id }}" 
                                              name="description" rows="3">{{ $todo->description }}</textarea>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" 
                                           id="completed{{ $todo->id }}" name="completed" value="1" 
                                           {{ $todo->completed ? 'checked' : '' }}>
                                    <label class="form-check-label" for="completed{{ $todo->id }}">
                                        Выполнено
                                    </label>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                                <button type="submit" class="btn btn-primary">Сохранить</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <h4 class="text-muted">У вас пока нет задач</h4>
                <p class="text-muted">Создайте свою первую задачу!</p>
            </div>
        @endforelse
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Новая задача</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('todos.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label">Название</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Описание</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Создать задачу</button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-body text-center">
                <h6>Статистика</h6>
                <p class="mb-1">Всего задач: <strong>{{ $todos->count() }}</strong></p>
                <p class="mb-1">Выполнено: <strong>{{ $todos->where('completed', true)->count() }}</strong></p>
                <p class="mb-0">Осталось: <strong>{{ $todos->where('completed', false)->count() }}</strong></p>
            </div>
        </div>
    </div>
</div>
@endsection