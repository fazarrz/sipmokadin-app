<x-filament::page>
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-semibold">Total Schedules</h3>
                <p class="text-2xl mt-2">{{ $totalSchedules }}</p>
            </div>

            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-semibold">Total Users</h3>
                <p class="text-2xl mt-2">{{ $totalUsers }}</p>
            </div>

            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-semibold">Total Umkms</h3>
                <p class="text-2xl mt-2">{{ $totalUmkms }}</p>
            </div>
        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Pie Chart: status jadwal -->
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-semibold mb-2">Schedule Status</h3>
                <canvas id="scheduleStatusChart"></canvas>
            </div>

            <!-- Line Chart: jumlah UMKM per bulan -->
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-semibold mb-2">Total UMKM per Month</h3>
                <canvas id="umkmChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Pie Chart: status jadwal
        const ctxStatus = document.getElementById('scheduleStatusChart').getContext('2d');
        new Chart(ctxStatus, {
            type: 'pie',
            data: {
                labels: {!! json_encode(array_keys($scheduleStatusData)) !!},
                datasets: [{
                    data: {!! json_encode(array_values($scheduleStatusData)) !!},
                    backgroundColor: ['#3b82f6', '#16a34a', '#ef4444']
                }]
            },
            options: {
                responsive: true,
            }
        });

        // Line Chart: UMKM per bulan
        const ctxUmkm = document.getElementById('umkmChart').getContext('2d');
        new Chart(ctxUmkm, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_keys($umkmPerMonth)) !!},
                datasets: [{
                    label: 'UMKM',
                    data: {!! json_encode(array_values($umkmPerMonth)) !!},
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.2)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
            }
        });
    </script>
</x-filament::page>
