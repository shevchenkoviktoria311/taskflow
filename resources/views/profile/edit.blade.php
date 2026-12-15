@extends('layouts.app')
@section('title', 'Профиль')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">

        {{-- Карточка профиля с аватаркой --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-person-circle"></i> Мой профиль</h4>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <img src="{{ Auth::user()->avatar_url }}"
                         alt="Аватар" loading="lazy"
                         class="rounded-circle border border-3 border-primary"
                         style="width: 150px; height: 150px; object-fit: cover;">
                    <h5 class="mt-3">{{ Auth::user()->name }}</h5>
                    <p class="text-muted mb-0">{{ Auth::user()->email }}</p>
                    <small class="text-muted">
                        Регистрация: {{ Auth::user()->created_at->format('d.m.Y') }}
                    </small>
                </div>

                {{-- Форма загрузки аватарки --}}
                <div class="card bg-light">
                    <div class="card-body">
                        <h6 class="card-title"><i class="bi bi-camera"></i> Изменить аватарку</h6>
                        <form method="POST" action="{{ route('profile.avatar.update') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <input type="file" name="avatar" class="form-control" accept="image/*" required>
                                <div class="form-text">JPG, PNG, WEBP, до 2 МБ</div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bi bi-upload"></i> Загрузить
                                </button>
                                @if(Auth::user()->avatar)
                                    <form method="POST" action="{{ route('profile.avatar.remove') }}">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm"
                                                onclick="return confirm('Удалить аватарку?')">
                                            <i class="bi bi-trash"></i> Удалить
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>

                @if (session('status') === 'avatar-updated')
                    <div class="alert alert-success mt-3 mb-0">
                        <i class="bi bi-check-circle-fill"></i> Аватарка обновлена!
                    </div>
                @endif
                @if (session('status') === 'avatar-removed')
                    <div class="alert alert-info mt-3 mb-0">
                        <i class="bi bi-info-circle-fill"></i> Аватарка удалена.
                    </div>
                @endif
            </div>
        </div>

        {{-- Форма обновления имени/email --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person"></i> Информация о профиле</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Имя</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', Auth::user()->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', Auth::user()->email) }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Сохранить изменения
                    </button>
                </form>

                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success mt-3 mb-0">
                        <i class="bi bi-check-circle-fill"></i> Профиль обновлён!
                    </div>
                @endif
            </div>
        </div>

        {{-- Кнопка выхода --}}
        <div class="text-center">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger btn-lg">
                    <i class="bi bi-box-arrow-right"></i> Выйти из аккаунта
                </button>
            </form>
        </div>

    </div>
</div>
@endsection