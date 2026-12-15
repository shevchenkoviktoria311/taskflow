<x-guest-layout>
    <x-slot name="title">Вход</x-slot>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Электронная почта</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   required autofocus autocomplete="username"
                   placeholder="Введите email"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
            <label class="form-label">Пароль</label>
            <input id="password" type="password" name="password" required
                   autocomplete="current-password"
                   placeholder="Введите пароль"
                   class="form-control @error('password') is-invalid @enderror">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="text-center mb-4">
            <button type="submit" class="btn btn-primary cta-btn px-4">
                 Войти
            </button>
        </div>

        <p class="text-center mb-0 small text-muted">
            Нет аккаунта?
            <a href="{{ route('register') }}" class="text-decoration-none">Зарегистрироваться</a>
        </p>
    </form>
</x-guest-layout>