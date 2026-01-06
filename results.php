<?php
// results.php
require_once 'db.php';
require_once 'questions.php';

try {
    // efficient fetching: get all Likert data in one go
    // Construct column list q1...q85
    $cols = [];
    for ($i = 1; $i <= 85; $i++)
        $cols[] = "q$i";
    $colStr = implode(", ", $cols);

    $stmt = $pdo->query("SELECT $colStr FROM responses");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $total_responses = count($rows);

    // Initialize counters
    $results = [];
    foreach ($likert_questions as $id => $text) {
        $results[$id] = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
    }

    // Aggregate
    foreach ($rows as $row) {
        foreach ($likert_questions as $id => $text) {
            $val = $row["q$id"];
            if ($val >= 1 && $val <= 5) {
                $results[$id][$val]++;
            }
        }
    }

    // Prepare data for JS
    // Structure: [question_id => [count1, count2, ...]]
    $chartData = [];
    foreach ($results as $id => $counts) {
        $chartData[$id] = array_values($counts); // [c1, c2, c3, c4, c5]
    }

} catch (Exception $e) {
    die("Error fetching results: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey Results</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f172a;
            color: #e2e8f0;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #0f172a;
        }

        ::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }
    </style>
</head>

<body class="py-12 px-4 min-h-screen">

    <div class="max-w-7xl mx-auto space-y-8">

        <div
            class="bg-[#1e293b] rounded-xl shadow-2xl p-8 border-t-8 border-[#8b5cf6] flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h1 class="text-3xl font-light text-white mb-2">Survey Results</h1>
                <p class="text-slate-400">Total Responses: <span
                        class="font-bold text-[#8b5cf6]"><?php echo $total_responses; ?></span></p>
            </div>
            <a href="index.php"
                class="bg-[#8b5cf6]/10 text-[#8b5cf6] border border-[#8b5cf6]/50 hover:bg-[#8b5cf6] hover:text-white px-6 py-2 rounded-lg font-medium transition-all duration-300">
                Submit another response
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach ($likert_questions as $id => $text): ?>
                <div
                    class="bg-[#1e293b] rounded-xl shadow-lg p-5 border border-slate-700/50 flex flex-col hover:border-slate-600 transition-colors">
                    <div class="flex justify-between items-start mb-2">
                        <span
                            class="bg-slate-800 text-slate-400 text-[10px] font-mono py-0.5 px-2 rounded uppercase tracking-wider">
                            Q<?php echo $id; ?>
                        </span>
                    </div>
                    <p class="text-sm text-slate-300 mb-4 flex-grow line-clamp-3 leading-relaxed"
                        title="<?php echo htmlspecialchars($text); ?>">
                        <?php echo htmlspecialchars($text); ?>
                    </p>
                    <div class="h-40 relative">
                        <canvas id="chart<?php echo $id; ?>"></canvas>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <footer class="text-center text-xs text-slate-600 pb-8 pt-8">
            Created with Google Deepmind Agent
        </footer>

    </div>

    <script>
        // Set Chart.js Defaults for Dark Mode
        Chart.defaults.color = '#94a3b8'; // Slate 400
        Chart.defaults.borderColor = '#334155'; // Slate 700

        const labels = ['1', '2', '3', '4', '5'];

        // Modern gradient-like aesthetic
        const backgroundColors = [
            'rgba(244, 63, 94, 0.5)',   // Rose 500
            'rgba(249, 115, 22, 0.5)',  // Orange 500
            'rgba(234, 179, 8, 0.5)',   // Yellow 500
            'rgba(34, 197, 94, 0.5)',   // Green 500
            'rgba(139, 92, 246, 0.5)'   // Violet 500
        ];
        const borderColors = [
            'rgba(244, 63, 94, 1)',
            'rgba(249, 115, 22, 1)',
            'rgba(234, 179, 8, 1)',
            'rgba(34, 197, 94, 1)',
            'rgba(139, 92, 246, 1)'
        ];

        const createChart = (ctx, data) => {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Votes',
                        data: data,
                        backgroundColor: backgroundColors,
                        borderColor: borderColors,
                        borderWidth: 1,
                        borderRadius: 4,
                        barPercentage: 0.7
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, precision: 0 },
                            grid: { color: '#334155' }
                        },
                        x: {
                            display: true,
                            grid: { display: false }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleColor: '#f1f5f9',
                            bodyColor: '#e2e8f0',
                            borderColor: '#334155',
                            borderWidth: 1,
                            padding: 10
                        }
                    }
                }
            });
        };

        const allData = <?php echo json_encode($chartData); ?>;

        // Loop and init
        Object.keys(allData).forEach(id => {
            const ctx = document.getElementById('chart' + id);
            if (ctx) {
                createChart(ctx, allData[id]);
            }
        });
    </script>
</body>

</html>