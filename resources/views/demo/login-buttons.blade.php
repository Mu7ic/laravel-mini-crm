<div style="display: grid; gap: .75rem; margin-top: .5rem">
    <div style="text-align: center; font-size: .875rem; color: var(--gray-500)">
        {{ __('Demo: sign in with one click') }}
    </div>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: .5rem">
        @foreach (['manager' => __('As a manager'), 'head' => __('As the head of sales')] as $role => $label)
            <form method="POST" action="{{ route('demo.login', ['role' => $role]) }}">
                @csrf
                <x-filament::button type="submit" color="gray" outlined class="w-full" style="width: 100%">
                    {{ $label }}
                </x-filament::button>
            </form>
        @endforeach
    </div>
    <div style="text-align: center; font-size: .75rem; color: var(--gray-400)">
        {{ __('Demo data is reset every night.') }}
    </div>
</div>
