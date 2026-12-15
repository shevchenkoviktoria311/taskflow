@extends('layouts.app')
@section('title', $task->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">{{ $task->title }}</h4>
                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-pencil"></i> Изменить
                </a>
            </div>
            <div class="card-body">
                <p class="mb-3">
                    <span class="badge {{ $task->status_badge_class }}">{{ $task->status_label }}</span>
                    <span class="badge {{ $task->priority_badge_class }}">
                        {{ $task->priority === 'high' ? 'Высокий' : ($task->priority === 'medium' ? 'Средний' : 'Низкий') }}
                    </span>
                    @if($task->category)
                        <span class="badge" style="background: {{ $task->category->color }}">{{ $task->category->name }}</span>
                    @endif
                    @if($task->due_date)
                        <span class="badge bg-dark"><i class="bi bi-calendar-event"></i> до {{ $task->due_date->format('d.m.Y') }}</span>
                    @endif
                </p>

                <p class="text-muted">{{ $task->description ?: 'Описание отсутствует' }}</p>

                <hr>
                <h5><i class="bi bi-images"></i> Вложения</h5>
                @if($task->files->count())
                    <div class="row g-2">
                        @foreach($task->files as $i => $file)
                            <div class="col-4 col-md-3">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#galleryModal"
                                   onclick="showSlide({{ $i }})">
                                    <img src="{{ asset('uploads/' . $file->name) }}"
                                         class="img-fluid rounded border" loading="lazy"
                                         style="aspect-ratio: 1/1; object-fit: cover;"
                                         alt="{{ $file->original_name }}">
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <div class="modal fade" id="galleryModal" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content bg-dark">
                                <div class="modal-header border-0">
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-0">
                                    <div id="carousel" class="carousel slide" data-bs-ride="carousel">
                                        <div class="carousel-inner">
                                            @foreach($task->files as $i => $file)
                                                <div class="carousel-item @if($i===0) active @endif">
                                                    <img src="{{ asset('uploads/' . $file->name) }}" class="d-block w-100" alt="{{ $file->original_name }}">
                                                    <div class="carousel-caption d-none d-md-block">{{ $file->original_name }}</div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button class="carousel-control-prev" type="button" data-bs-target="#carousel" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon"></span>
                                        </button>
                                        <button class="carousel-control-next" type="button" data-bs-target="#carousel" data-bs-slide="next">
                                            <span class="carousel-control-next-icon"></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <script>
                        function showSlide(index) {
                            bootstrap.Carousel.getOrCreateInstance(document.getElementById('carousel')).to(index);
                        }
                    </script>
                @else
                    <p class="text-muted">Файлы не прикреплены</p>
                @endif

                <hr>
                <small class="text-muted">Создано: {{ $task->created_at->format('d.m.Y H:i') }}</small>
            </div>
        </div>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary mt-3">
            <i class="bi bi-arrow-left"></i> Назад к списку
        </a>
    </div>
</div>
@endsection