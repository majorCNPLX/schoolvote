<x-layouts.guest title="Welcome">
    <div class="card p-8 text-center">
        <h1 class="text-2xl font-bold text-slate-900">Student Council Elections</h1>
        <p class="mt-2 text-slate-600">Make your voice heard. Choose how you'd like to sign in.</p>
        <div class="mt-8 grid gap-3">
            <a href="{{ route('voter.login') }}" class="btn-primary py-3 text-base">I'm a student voter</a>
            <a href="{{ route('admin.login') }}" class="btn-secondary py-3">Administrator sign in</a>
        </div>
    </div>
</x-layouts.guest>
