<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="flex min-h-11 w-full items-center gap-3 rounded-kontrol px-3 text-ui font-medium text-tinta-pudar hover:bg-bata-muda hover:text-bata {{ $class ?? '' }}">
        <x-ui.icon name="sign-out" />Keluar
    </button>
</form>
