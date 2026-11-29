<x-filament-panels::page>
    @livewire(\App\Filament\Widgets\AdmissionsTrend::class)

    <x-filament::section heading="Monthly totals">
        <table class="staff-analytics-table">
            <thead><tr><th scope="col">Month</th><th scope="col">Applications received</th></tr></thead>
            <tbody>
                @foreach ($months as $month)
                    <tr><th scope="row">{{ $month['label'] }}</th><td>{{ $month['count'] }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </x-filament::section>
</x-filament-panels::page>
