@extends('layouts.app')
@section('title', 'Мои задачи')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0"><i class="bi bi-list-task"></i> Мои задачи</h1>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Новая задача
    </a>
</div>

{{-- Статистика --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-center p-3 border-primary">
            <h3 class="text-primary mb-0">{{ $stats['total'] }}</h3>
            <small class="text-muted">Всего задач</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center p-3 border-info">
            <h3 class="text-info mb-0">{{ $stats['in_progress'] }}</h3>
            <small class="text-muted">В работе</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center p-3 border-success">
            <h3 class="text-success mb-0">{{ $stats['done'] }}</h3>
            <small class="text-muted">Выполнено</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center p-3 border-danger">
            <h3 class="text-danger mb-0">{{ $stats['overdue'] }}</h3>
            <small class="text-muted">Просрочено</small>
        </div>
    </div>
</div>

{{-- Поиск и фильтры --}}
<form method="GET" action="{{ route('tasks.index') }}" class="card card-body mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control"
                   placeholder="Поиск по названию..." value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Все статусы</option>
                <option value="new" @selected(request('status') == 'new')>Новая</option>
                <option value="in_progress" @selected(request('status') == 'in_progress')>В работе</option>
                <option value="done" @selected(request('status') == 'done')>Выполнена</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="priority" class="form-select">
                <option value="">Все приоритеты</option>
                <option value="high" @selected(request('priority') == 'high')>Высокий</option>
                <option value="medium" @selected(request('priority') == 'medium')>Средний</option>
                <option value="low" @selected(request('priority') == 'low')>Низкий</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="category_id" class="form-select">
                <option value="">Все категории</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-outline-primary flex-grow-1">Применить</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary" title="Сбросить">
                <i class="bi bi-x-lg"></i>
            </a>
        </div>
    </div>
</form>

{{-- Категории --}}
<div class="card card-body mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0"><i class="bi bi-tags"></i> Категории</h5>
        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="bi bi-plus"></i> Добавить
        </button>
    </div>
    <div class="d-flex flex-wrap gap-2">
        @forelse($categories as $cat)
            <span class="badge d-flex align-items-center gap-2 p-2"
                  style="background: {{ $cat->color }}; font-size: 0.9rem;">
                {{ $cat->name }}
                <form method="POST" action="{{ route('categories.destroy', $cat) }}" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-close btn-close-white" style="font-size: 0.6rem;"
                            onclick="return confirm('Удалить категорию?')"></button>
                </form>
            </span>
        @empty
            <span class="text-muted">Категорий пока нет</span>
        @endforelse
    </div>
</div>

{{-- Список задач --}}
<div class="list-group">
    @forelse($tasks as $task)
        <div class="list-group-item list-group-item-action task-card">
            <div class="d-flex w-100 justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <h5 class="mb-1">
                        <a href="{{ route('tasks.show', $task) }}" class="text-decoration-none">
                            @if($task->status === 'done')
                                <s class="text-muted">{{ $task->title }}</s>
                            @else
                                {{ $task->title }}
                            @endif
                        </a>
                    </h5>
                    @if($task->description)
                        <p class="mb-1 text-muted small">{{ Str::limit($task->description, 150) }}</p>
                    @endif
                    <small class="text-muted d-flex flex-wrap gap-3">
                        @if($task->category)
                            <span class="badge" style="background: {{ $task->category->color }}">
                                {{ $task->category->name }}
                            </span>
                        @endif
                        @if($task->due_date)
                            <span><i class="bi bi-calendar-event"></i> {{ $task->due_date->format('d.m.Y') }}</span>
                        @endif
                        @if($task->files->count())
                            <span><i class="bi bi-paperclip"></i> {{ $task->files->count() }}</span>
                        @endif
                    </small>
                </div>
                <div class="ms-3 d-flex flex-column gap-1 align-items-end">
                    <span class="badge {{ $task->status_badge_class }}">{{ $task->status_label }}</span>
                    <span class="badge {{ $task->priority_badge_class }}">
                        {{ $task->priority === 'high' ? 'Высокий' : ($task->priority === 'medium' ? 'Средний' : 'Низкий') }}
                    </span>
                    <div class="btn-group btn-group-sm mt-1">
                        <a href="{{ route('tasks.show', $task) }}" class="btn btn-outline-secondary" title="Открыть">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline-primary" title="Редактировать">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                              onsubmit="return confirm('Удалить задачу?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger" title="Удалить">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info text-center">
            Задач пока нет. <a href="{{ route('tasks.create') }}">Создайте первую!</a>
        </div>
    @endforelse
</div>

<div class="mt-3">{{ $tasks->links() }}</div>

{{-- Модалка категории --}}
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('categories.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Новая категория</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Название</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Цвет</label>
                    <input type="color" name="color" class="form-control form-control-color" value="#0d6efd">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                <button type="submit" class="btn btn-primary">Создать</button>
            </div>
        </form>
    </div>
</div>

@endsection