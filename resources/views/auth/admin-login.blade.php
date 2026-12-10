<x-layouts.guest title="Admin Login">
    <div class="card p-8">
        <h1 class="text-xl font-bold text-slate-900">Administrator sign in</h1>
        <p class="mt-1 text-sm text-slate-600">Manage elections, candidates and voters.</p>

        <div class="mt-6"><x-flash /></div>

        <form method="POST" action="{{ url('/admin/login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="input">
                <x-field-error name="email" />
            </div>
            <div>
                <label for="password" class="label">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="input">
                <x-field-error name="password" />
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600"> Remember me
            </label>
            <button type="submit" class="btn-primary w-full py-2.5">Sign in</button>
        </form>
        <p class="mt-6 text-center text-sm"><a href="{{ route('voter.login') }}" class="text-indigo-600 hover:underline">Student? Vote here →</a></p>
    </div>
</x-layouts.guest>
