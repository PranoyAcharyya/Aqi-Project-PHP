<?php

// Load helper functions
require __DIR__ . '/Inc/function.inc.php';

// Default city variable
$city = null;

// 1. Get the city name from the query string (?city=XYZ)
if (!empty($_GET['city'])) {
    $city = $_GET['city'];
}

$filename = null;
$cityInformation = []; // To store city details (flag, filename, etc.)

if (!empty($city)) {
    // 2. Load all cities from index.json
    $cities = json_decode(
        file_get_contents(__DIR__ . '/../data/index.json'),
        true
    );

    // 3. Find the filename for the requested city
    foreach ($cities as $currentCity) {
        if ($currentCity['city'] === $city) {
            $filename = $currentCity['filename'];
            $cityInformation = $currentCity;
            break;
        }
    }

    // 4. If filename is found, load the compressed JSON data
    if (!empty($filename)) {
        $results = json_decode(
            file_get_contents('compress.bzip2://' . __DIR__ . '/../data/' . $filename),
            true
        )['results'];

        // Units for pm25 & pm10 (to show like µg/m³)
        $units = [
            'pm25' => null,
            'pm10' => null
        ];

        // 5. Find the measurement units (only once, no need to repeat in every loop)
        foreach ($results as $result) {
            if (!empty($units['pm25']) && !empty($units['pm10'])) break;

            if ($result['parameter'] === 'pm25') {
                $units['pm25'] = $result['unit'];
            }
            if ($result['parameter'] === 'pm10') {
                $units['pm10'] = $result['unit'];
            }
        }

        // 6. Collect stats for both pm25 and pm10
        $stats = [];
        foreach ($results as $result) {
            // Only keep pm25 or pm10 results
            if ($result['parameter'] !== 'pm25' && $result['parameter'] !== 'pm10') continue;

            // Ignore negative values (invalid readings)
            if ($result['value'] < 0) continue;

            // Extract year-month (YYYY-MM)
            $month = substr($result['date']['local'], 0, 7);

            // If month not initialized yet, create it with empty arrays
            if (!isset($stats[$month])) {
                $stats[$month] = [
                    'pm25' => [],
                    'pm10' => []
                ];
            }

            // Store the measurement in the correct bucket
            $stats[$month][$result['parameter']][] = $result['value'];
        }
    }
}

?>

<?php require __DIR__ . '/Views/header.php' ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Pass PHP stats into JS
    const chartData = <?php echo json_encode($stats ?? []); ?>;

    if (Object.keys(chartData).length === 0) return;

    // Sort months chronologically (YYYY-MM)
    const labels = Object.keys(chartData).sort((a, b) => new Date(a) - new Date(b));

    // Compute monthly averages for PM 2.5
    const pm25Values = labels.map(month => {
        const arr = chartData[month].pm25;
        return arr.length ? (arr.reduce((a, b) => a + b, 0) / arr.length).toFixed(2) : null;
    });

    // Compute monthly averages for PM 10
    const pm10Values = labels.map(month => {
        const arr = chartData[month].pm10;
        return arr.length ? (arr.reduce((a, b) => a + b, 0) / arr.length).toFixed(2) : null;
    });

    // Create chart
    new Chart(document.getElementById('aqi-chart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'PM 2.5 (µg/m³)',
                    data: pm25Values,
                    borderColor: 'red',
                    backgroundColor: 'rgba(255,0,0,0.2)',
                    fill: true,
                    tension: 0.3
                },
                {
                    label: 'PM 10 (µg/m³)',
                    data: pm10Values,
                    borderColor: 'blue',
                    backgroundColor: 'rgba(0,0,255,0.2)',
                    fill: true,
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Monthly Air Quality'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>

<?php if (empty($city)): ?>
    <!-- Show error if city is not provided -->
    <h2 class="text-center text-red-600 text-xl font-semibold mt-6">
        The city could not be loaded
    </h2>
<?php else: ?>

    <h1 class="text-2xl font-bold mt-6 text-center">
        <?php echo e($cityInformation['city']); ?> <?php echo e($cityInformation['flag'] ?? ''); ?>
    </h1>

    <?php if (!empty($stats)): ?>
        <!-- Chart -->
        <div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded-xl shadow">
            <canvas id="aqi-chart" class="w-full h-96"></canvas>
        </div>

        <!-- Display results in a Tailwind-styled table -->
        <div class="overflow-x-auto mt-6 max-w-4xl mx-auto">
            <table class="min-w-full border border-gray-200 rounded-lg shadow-md">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 border-b">Month</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 border-b">PM 2.5</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700 border-b">PM 10</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($stats as $month => $measurements): ?>
                        <tr class="hover:bg-gray-50">
                            <!-- Month -->
                            <td class="px-6 py-3 text-sm text-gray-800">
                                <?php echo e($month) ?>
                            </td>

                            <!-- PM 2.5 -->
                            <td class="px-6 py-3 text-sm text-gray-600">
                                <?php if (!empty($measurements['pm25'])): ?>
                                    <?php echo e(round(array_sum($measurements['pm25']) / count($measurements['pm25']), 2)); ?>
                                    <?php echo e($units['pm25']); ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>

                            <!-- PM 10 -->
                            <td class="px-6 py-3 text-sm text-gray-600">
                                <?php if (!empty($measurements['pm10'])): ?>
                                    <?php echo e(round(array_sum($measurements['pm10']) / count($measurements['pm10']), 2)); ?>
                                    <?php echo e($units['pm10']); ?>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

<?php endif; ?>

<?php require __DIR__ . '/Views/footer.php'; ?>
