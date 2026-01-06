<?php
// Generate Schema SQL
echo "CREATE DATABASE IF NOT EXISTS survey_db;\n";
echo "USE survey_db;\n\n";
echo "DROP TABLE IF EXISTS responses;\n";
echo "CREATE TABLE responses (\n";
echo "    id INT AUTO_INCREMENT PRIMARY KEY,\n";

for ($i = 1; $i <= 85; $i++) {
    // Make columns nullable or ensure we handle them, but typically NOT NULL for required surveys
    // Based on previous code they were NOT NULL. I'll keep them standard but maybe nullable is safer if user skips?
    // User said "Indicators required question" in HTML, so database should probably allow NULL if we want to be safe, 
    // or NOT NULL if we strictly enforce. I'll use simple INT for now without NOT NULL to be flexible during dev, 
    // but the app logic enforces it.
    echo "    q$i INT,\n";
}

echo "    gender VARCHAR(50),\n";
echo "    discipline VARCHAR(100),\n";
echo "    age INT,\n";
echo "    degree VARCHAR(50),\n";
echo "    position VARCHAR(100),\n";
echo "    institution VARCHAR(255),\n";
echo "    experience_years VARCHAR(50),\n";
echo "    papers_count INT,\n";
echo "    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP\n";
echo ");\n";
