<x-layout title="Log in">
    <div class="login">
        <p class="brand">{{ config('app.name') }}</p>
        <h1>Log in to the admin panel</h1>
        <form method="POST" action="{{ route('login.store') }}" class="stack" autocomplete="off">
            @csrf
            <x-field name="email" label="Email">
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="off" required autofocus
                       @error('email') aria-invalid="true" aria-describedby="email-note" @enderror>
            </x-field>
            <x-field name="password" label="Password">
                <input id="password" name="password" type="password" autocomplete="current-password" required
                       @error('password') aria-invalid="true" aria-describedby="password-note" @enderror>
            </x-field>
            <label class="check"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Remember me</label>
            <button class="button button-primary button-block" type="submit">Log in</button>
        </form>
    </div>
</x-layout>
