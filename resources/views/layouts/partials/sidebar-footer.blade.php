<div class="di-atas-blau border-t border-putih/20 p-4 text-putih">
    <p class="px-3 text-ui font-semibold wrap-anywhere">{{ auth()->user()->name }}</p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="flex min-h-11 w-full items-center gap-3 rounded-kontrol px-3 text-ui font-medium text-bilas hover:bg-blau hover:text-putih">
            <x-ui.icon name="sign-out" />Keluar
        </button>
    </form>
</div>
