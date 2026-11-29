<x-filament-widgets::widget>
    <div class="staff-recent-grid">
        @foreach ($queues as $queue)
            <x-filament::section>
                <x-slot name="heading">{{ $queue['title'] }}</x-slot>
                <x-slot name="afterHeader">
                    <a class="staff-card-link" href="{{ $queue['url'] }}">View all</a>
                </x-slot>
                <ul class="staff-records">
                    @forelse ($queue['records'] as $record)
                        <li>
                            <a href="{{ $queue['resource']::getUrl('view', ['record' => $record]) }}">
                                <div><strong>{{ $record->name }}</strong><span>{{ $record->class_label ?? $record->vacancy_title ?? ucfirst($record->enquiry_type ?? '') }}</span></div>
                                <time datetime="{{ $record->created_at->toAtomString() }}">{{ $record->created_at->timezone(config('workflows.timezone'))->format('j M') }}</time>
                            </a>
                        </li>
                    @empty
                        <li class="staff-empty">No submissions yet.</li>
                    @endforelse
                </ul>
            </x-filament::section>
        @endforeach
    </div>
</x-filament-widgets::widget>
