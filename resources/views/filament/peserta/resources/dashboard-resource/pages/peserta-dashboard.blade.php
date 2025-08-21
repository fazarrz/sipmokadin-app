<x-filament::page>
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-semibold">Total Schedules</h3>
                <p class="text-2xl mt-2">{{ $totalSchedule }}</p>
            </div>

            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-semibold">Total Progress</h3>
                <p class="text-2xl mt-2">{{ $totalProgress }}</p>
            </div>

            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-semibold">Total Evaluations</h3>
                <p class="text-2xl mt-2">{{ $totalEvaluation }}</p>
            </div>
        </div>
    </div>
</x-filament::page>
