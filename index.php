<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholarly Publishing Survey</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f172a;
            color: #e2e8f0;
        }

        .form-header {
            border-top: 8px solid #8b5cf6;
        }

        /* Lighter purple for dark mode contrast */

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

    <div class="max-w-3xl mx-auto space-y-6">

        <!-- Header Card -->
        <div class="bg-[#1e293b] rounded-xl shadow-2xl p-8 form-header border border-slate-700">
            <h1 class="text-4xl font-light text-white mb-3">Transparency in Scholarly Publishing</h1>
            <p class="text-slate-400 text-sm leading-relaxed mb-6">
                To what extent do the following practices reflect your commitment to transparency and openness in
                scholarly publishing?
            </p>
            <p class="text-rose-400 text-xs font-semibold uppercase tracking-wide">* Indicates required question</p>
        </div>

        <form action="process_submission.php" method="POST" class="space-y-6">

            <?php
            require_once 'questions.php'; // Load questions
            ?>

            <!-- Likert Scale Questions -->
            <?php foreach ($likert_questions as $id => $text): ?>
                <div
                    class="bg-[#1e293b] rounded-xl shadow-lg p-6 border border-slate-700 hover:border-slate-600 transition-all duration-300">
                    <div class="flex items-start gap-4 mb-6">
                        <span
                            class="bg-slate-700 text-slate-300 text-xs font-mono py-1 px-2 rounded"><?php echo sprintf("%02d", $id); ?></span>
                        <p class="text-lg text-slate-200 font-light leading-snug">
                            <?php echo $text; ?> <span class="text-rose-400">*</span>
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-700/50">
                        <div class="flex flex-col sm:flex-row justify-between items-center text-sm text-slate-400">
                            <span class="text-xs font-medium uppercase tracking-wider text-slate-500 mb-2 sm:mb-0">Not at
                                all</span>

                            <div class="flex gap-4 sm:gap-8 justify-center w-full px-4">
                                <?php foreach ([1, 2, 3, 4, 5] as $val): ?>
                                    <label class="flex flex-col items-center cursor-pointer group relative">
                                        <input type="radio" name="q<?php echo $id; ?>" value="<?php echo $val; ?>" required
                                            class="peer sr-only">

                                        <span
                                            class="mb-3 text-slate-500 font-medium group-hover:text-white peer-checked:text-[#8b5cf6] peer-checked:font-bold transition-colors"><?php echo $val; ?></span>

                                        <div
                                            class="w-6 h-6 rounded-full border-2 border-slate-600 bg-slate-800 
                                            group-hover:border-slate-400 transition-all duration-200
                                            peer-checked:bg-[#8b5cf6] peer-checked:border-[#8b5cf6]
                                            peer-focus:ring-2 peer-focus:ring-offset-2 peer-focus:ring-offset-[#1e293b] peer-focus:ring-[#8b5cf6]">
                                        </div>
                                    </label>
                                <?php endforeach; ?>
                            </div>

                            <span class="text-xs font-medium uppercase tracking-wider text-slate-500 mt-2 sm:mt-0">Great
                                extent</span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Demographic Questions -->
            <div class="bg-[#1e293b] rounded-xl shadow-lg p-8 border border-slate-700 mt-12">
                <h2 class="text-2xl font-light text-white mb-6 border-b border-slate-700 pb-4">Demographics</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <?php foreach ($demographic_questions as $key => $q): ?>
                        <div
                            class="space-y-2 col-span-1 <?php echo ($q['type'] === 'text' && stripos($q['text'], 'institution') !== false) ? 'md:col-span-2' : ''; ?>">
                            <label class="block text-sm font-medium text-slate-300">
                                <?php echo $q['text']; ?>
                            </label>

                            <?php if ($q['type'] === 'select'): ?>
                                <div class="relative">
                                    <select name="<?php echo $key; ?>"
                                        class="w-full appearance-none bg-slate-900 border border-slate-600 text-slate-200 p-3 rounded-lg focus:border-[#8b5cf6] focus:ring-1 focus:ring-[#8b5cf6] outline-none transition-colors">
                                        <option value="" disabled selected>Select an option</option>
                                        <?php foreach ($q['options'] as $opt): ?>
                                            <option value="<?php echo htmlspecialchars($opt); ?>">
                                                <?php echo htmlspecialchars($opt); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div
                                        class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20">
                                            <path
                                                d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                                        </svg>
                                    </div>
                                </div>

                            <?php elseif ($q['type'] === 'number'): ?>
                                <input type="number" name="<?php echo $key; ?>"
                                    class="w-full bg-slate-900 border border-slate-600 text-slate-200 p-3 rounded-lg focus:border-[#8b5cf6] focus:ring-1 focus:ring-[#8b5cf6] outline-none transition-colors"
                                    placeholder="e.g. 25">

                            <?php else: // text ?>
                                <input type="text" name="<?php echo $key; ?>"
                                    class="w-full bg-slate-900 border border-slate-600 text-slate-200 p-3 rounded-lg focus:border-[#8b5cf6] focus:ring-1 focus:ring-[#8b5cf6] outline-none transition-colors"
                                    placeholder="Your answer...">
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-between items-center pt-8 pb-12">
                <button type="submit"
                    class="bg-gradient-to-r from-[#8b5cf6] to-[#6366f1] text-white px-8 py-3 rounded-lg font-semibold shadow-lg shadow-purple-500/30 hover:shadow-purple-500/50 transform hover:-translate-y-0.5 transition-all duration-200">
                    Submit Survey
                </button>
                <button type="button"
                    class="text-slate-400 hover:text-white font-medium text-sm px-4 py-2 hover:bg-slate-800 rounded-lg transition-colors"
                    onclick="if(confirm('Are you sure you want to clear the form?')) document.querySelector('form').reset()">
                    Clear form
                </button>
            </div>

        </form>

        <footer class="text-center text-xs text-slate-600 pb-8">
            Created with Google Deepmind Agent
        </footer>
    </div>
</body>

</html>