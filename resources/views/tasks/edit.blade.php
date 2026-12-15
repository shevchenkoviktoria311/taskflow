@extends('layouts.app')
@section('title', 'Редактировать задачу')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-warning">
                <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Редактировать задачу</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('tasks.update', $task) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Название <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $task->title) }}" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Описание</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                  rows="4">{{ old('description', $task->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Категория</label>
                            <select name="category_id" class="form-select">
                                <option value="">— Без категории —</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected(old('category_id', $task->category_id)==$cat->id)>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Приоритет <span class="text-danger">*</span></label>
                            <select name="priority" class="form-select" required>
                                <option value="low" @selected(old('priority', $task->priority)=='low')>🟢 Низкий</option>
                                <option value="medium" @selected(old('priority', $task->priority)=='medium')>🟡 Средний</option>
                                <option value="high" @selected(old('priority', $task->priority)=='high')>🔴 Высокий</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Статус <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="new" @selected(old('status', $task->status)=='new')>Новая</option>
                                <option value="in_progress" @selected(old('status', $task->status)=='in_progress')>В работе</option>
                                <option value="done" @selected(old('status', $task->status)=='done')>Выполнена</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Срок выполнения</label>
                            <input type="date" name="due_date" class="form-control"
                                   value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">📷 Добавить фотографии</label>
                        <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                        <div class="form-text">JPG, PNG, WEBP, до 5 МБ каждый</div>
                    </div>

                    @if($task->files->count())
                        <div class="mb-3">
                            <label class="form-label">Текущие файлы (отметьте для удаления)</label>
                            <div class="d-flex flex-wrap gap-3">
                                @foreach($task->files as $file)
                                    <div class="text-center">
                                        <img src="{{ asset('uploads/' . $file->name) }}" class="img-thumbnail"
                                             style="width: 100px; height: 100px; object-fit: cover;" loading="lazy" alt="{{ $file->original_name }}">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remove_files[]" value="{{ $file->id }}" id="f{{ $file->id }}">
                                            <label class="form-check-label small text-danger" for="f{{ $file->id }}">Удалить</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
   </i> Сохранить
</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection