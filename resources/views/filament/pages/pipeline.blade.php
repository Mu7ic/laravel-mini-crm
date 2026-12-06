<x-filament-panels::page>
    <style>
        .crm-board { display: flex; gap: 1rem; overflow-x: auto; padding-bottom: 1rem; align-items: flex-start; }
        .crm-column { flex: 0 0 17rem; border-radius: 0.75rem; background: var(--gray-100); padding: 0.75rem; }
        .dark .crm-column { background: var(--gray-900); }
        .crm-column-head { display: flex; justify-content: space-between; align-items: baseline; gap: .5rem; margin-bottom: .25rem; }
        .crm-column-total { font-size: .8125rem; color: var(--gray-500); margin-bottom: .75rem; }
        .crm-column-list { display: flex; flex-direction: column; gap: .5rem; min-height: 4rem; }
        .crm-card { display: block; border-radius: .5rem; background: white; padding: .75rem; box-shadow: 0 1px 2px rgb(0 0 0 / .06); border: 1px solid var(--gray-200); cursor: grab; }
        .dark .crm-card { background: var(--gray-800); border-color: var(--gray-700); }
        .crm-card:hover { border-color: var(--primary-400); }
        .crm-card-title { font-weight: 600; font-size: .875rem; line-height: 1.3; }
        .crm-card-company { font-size: .75rem; color: var(--gray-500); margin-top: .125rem; }
        .crm-card-foot { display: flex; justify-content: space-between; align-items: center; margin-top: .5rem; font-size: .8125rem; }
        .crm-card-amount { font-weight: 600; }
        .crm-card-meta { color: var(--gray-500); font-size: .75rem; }
        .crm-card-meta.is-overdue { color: var(--danger-600); }
        .crm-empty { font-size: .75rem; color: var(--gray-400); text-align: center; padding: 1rem 0; }
    </style>

    @if ($ownerOptions = $this->getOwnerOptions())
        <div style="max-width: 20rem">
            <x-filament::input.wrapper>
                <x-filament::input.select wire:model.live="ownerId">
                    <option value="">{{ __('All managers') }}</option>
                    @foreach ($ownerOptions as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>
        </div>
    @endif

    <div class="crm-board">
        @foreach ($this->getColumns() as $column)
            <section class="crm-column" wire:key="stage-{{ $column['stage']->id }}">
                <div class="crm-column-head">
                    <x-filament::badge :color="$column['stage']->color">{{ $column['stage']->name }}</x-filament::badge>
                    <span class="crm-card-meta">{{ $column['deals']->count() }}</span>
                </div>
                <div class="crm-column-total">
                    {{ $column['total'] }}
                    @if ($column['stage']->isClosed())
                        · {{ __('last :days days', ['days' => \App\Filament\Pages\Pipeline::CLOSED_DAYS]) }}
                    @endif
                </div>

                <div
                    class="crm-column-list"
                    x-sortable
                    x-sortable-group="deals"
                    data-stage="{{ $column['stage']->id }}"
                    x-on:end.stop="
                        $event.to.dataset.stage && $wire.moveDeal(
                            Number($event.item.getAttribute('x-sortable-item')),
                            Number($event.to.dataset.stage),
                            $event.to.sortable.toArray(),
                        )
                    "
                >
                    @forelse ($column['deals'] as $deal)
                        <a
                            href="{{ $this->getDealUrl($deal) }}"
                            wire:navigate
                            wire:key="deal-{{ $deal->id }}"
                            x-sortable-item="{{ $deal->id }}"
                            x-sortable-handle
                            class="crm-card"
                        >
                            <div class="crm-card-title">{{ $deal->title }}</div>
                            @if ($deal->company)
                                <div class="crm-card-company">{{ $deal->company->name }}</div>
                            @endif
                            <div class="crm-card-foot">
                                <span class="crm-card-amount">{{ \App\Support\Money::format($deal->amount) }}</span>
                                @if ($deal->closed_at === null && $deal->expected_close_on)
                                    <span @class(['crm-card-meta', 'is-overdue' => $deal->expected_close_on->isPast()])>
                                        {{ $deal->expected_close_on->format('d.m') }}
                                    </span>
                                @endif
                            </div>
                            @if ($ownerOptions && $deal->owner)
                                <div class="crm-card-meta" style="margin-top: .25rem">{{ $deal->owner->name }}</div>
                            @endif
                        </a>
                    @empty
                        <div class="crm-empty">{{ __('Drag a deal here') }}</div>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>
</x-filament-panels::page>
