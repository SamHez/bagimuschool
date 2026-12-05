@php
    use App\Filament\Resources\{ArticleResource, GalleryAlbumResource, IntakeResource, SiteSettingResource, VacancyResource};
    use App\Support\SchoolActivity;

    $user = filament()->auth()->user();
    $items = $user ? SchoolActivity::notificationQueue()->latest('id')->limit(8)->get(['id', 'kind', 'reference', 'created_at']) : collect();
    $unread = $user ? SchoolActivity::unreadNotifications($user->id) : null;
    $unreviewed = $unread?->count() ?? 0;
    $unreadIds = $unread && $items->isNotEmpty() ? $unread->whereKey($items->modelKeys())->pluck('id')->all() : [];
    $quickAdd = array_filter([
        IntakeResource::class => 'New Intake',
        VacancyResource::class => 'New Vacancy',
        ArticleResource::class => 'New Article',
        GalleryAlbumResource::class => 'New Gallery Album',
    ], fn (string $resource) => $resource::canCreate(), ARRAY_FILTER_USE_KEY);
@endphp

@if ($user)
    <div class="staff-topbar-tools">
        <div x-data="{
            count: @js($unreviewed), unread: @js($unreadIds), busy: false, failed: false,
            async update(change) {
                if (this.busy) return;
                this.busy = true;
                this.failed = false;
                try {
                    const response = await fetch($root.dataset.endpoint, {
                        method: 'POST',
                        headers: {'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': $root.dataset.csrf},
                        body: JSON.stringify(change),
                    });
                    if (!response.ok) throw new Error('Notification update failed');
                    this.count = (await response.json()).unread;
                    this.unread = change.unread ? [...this.unread, change.unread] : [];
                } catch {
                    this.failed = true;
                } finally {
                    this.busy = false;
                }
            }
        }" data-endpoint="{{ route('staff.notifications', absolute: false) }}" data-csrf="{{ csrf_token() }}">
            <button type="button" class="staff-tool-button staff-notification-trigger" aria-haspopup="dialog"
                x-bind:aria-label="'Notifications (' + count + ' unread)'"
                x-on:click="$refs.notifications.showModal(); if (count && {{ (int) ($items->first()?->id ?? 0) }}) update({through: {{ (int) ($items->first()?->id ?? 0) }}})">
                <x-heroicon-o-bell aria-hidden="true" />
                <span class="staff-notification-count" x-cloak x-show="count" x-text="count > 99 ? '99+' : count"></span>
            </button>
            <dialog class="staff-notifications" x-ref="notifications" aria-labelledby="staff-notification-title" x-on:click.self="$refs.notifications.close()">
                <div class="staff-notification-body">
                    <header><h2 id="staff-notification-title">Notifications</h2>
                        <button type="button" class="staff-tool-button" autofocus aria-label="Close notifications" x-on:click="$refs.notifications.close()"><x-heroicon-o-x-mark aria-hidden="true" /></button>
                    </header>
                    <p aria-live="polite" x-text="count + ' unread'"></p>
                    <p x-cloak x-show="failed" role="status">Could not update notifications. Please try again.</p>
                    <ul class="staff-records">
                        @forelse ($items as $item)
                            <li>
                                <a href="{{ $item->kind->resource()::reviewUrl($item) }}">
                                    <div><strong>{{ $item->kind->label() }}</strong><span>{{ $item->reference }}</span></div>
                                    <time datetime="{{ $item->created_at->toAtomString() }}">{{ $item->created_at->timezone(config('workflows.timezone'))->format('j M') }}</time>
                                </a>
                                <button type="button" class="staff-card-link" x-bind:disabled="busy || unread.includes({{ $item->id }})"
                                    x-on:click="update({unread: {{ $item->id }}})"
                                    x-text="unread.includes({{ $item->id }}) ? 'Unread' : 'Mark as unread'"></button>
                            </li>
                        @empty
                            <li class="staff-empty">You’re up to date.</li>
                        @endforelse
                    </ul>
                </div>
            </dialog>
        </div>
        @if ($quickAdd !== [])
            <x-filament::dropdown placement="bottom-end" teleport>
                <x-slot name="trigger">
                    <button type="button" class="staff-quick-add"><x-heroicon-o-plus aria-hidden="true" /><span>Quick Add</span></button>
                </x-slot>
                <x-filament::dropdown.list>
                    @foreach ($quickAdd as $resource => $label)
                        <x-filament::dropdown.list.item tag="a" :href="$resource::getUrl(parameters: ['action' => 'create'])">{{ $label }}</x-filament::dropdown.list.item>
                    @endforeach
                </x-filament::dropdown.list>
            </x-filament::dropdown>
        @endif

        <x-filament::dropdown placement="bottom-end" teleport>
            <x-slot name="trigger">
                <button type="button" aria-label="Account menu for {{ $user->name }}" class="staff-account-trigger">
                    <x-filament-panels::avatar.user :user="$user" />
                    <span>{{ $user->name }}</span>
                    <x-heroicon-o-chevron-down aria-hidden="true" />
                </button>
            </x-slot>
            <x-filament::dropdown.list>
                @if (SiteSettingResource::canViewAny())
                    <x-filament::dropdown.list.item tag="a" icon="heroicon-o-cog-6-tooth" :href="SiteSettingResource::getUrl()">Site Settings</x-filament::dropdown.list.item>
                @endif
                <x-filament::dropdown.list.item tag="a" icon="heroicon-o-arrow-top-right-on-square" :href="route('home', absolute: false)">View Website</x-filament::dropdown.list.item>
            </x-filament::dropdown.list>
        </x-filament::dropdown>

        <form method="post" action="{{ filament()->getLogoutUrl() }}">
            @csrf
            <button type="submit" aria-label="Log out" title="Log out" class="staff-tool-button staff-logout"><x-heroicon-o-arrow-right-start-on-rectangle aria-hidden="true" /></button>
        </form>
    </div>
@endif
