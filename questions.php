<?php

$likert_questions = [
    1 => "I disseminate my research work through subject and/or institutional repositories prior to publication in a journal.",
    2 => "I leverage social media (Twitter, Facebook, Instagram, blogs etc.) to promote my research.",
    3 => "I share links to my publications and relevant news about their publication on social media.",
    4 => "I post the peer-reviewed version of my publications on scholarly social media platforms (e.g. ResearchGate, LinkedIn, Academia, etc).",
    5 => "I participate in online forums (including social media platforms) and share insights from my research process.",
    6 => "I included data as supplementary materials in a published paper.",
    7 => "I host data on a website, making files available for download.",
    8 => "I host data on digital repositories such as Dryad, Figshare and Zenodo.",
    9 => "I share my data to enhance the reproducibility of research findings.",
    10 => "I share data to facilitate its reuse by others.",
    11 => "I share data to facilitate its preservation and ensure future accessibility.",
    12 => "I share data to support, promote, and comply with open science policies.",
    13 => "I share data to ensure compliance with journal publication policies.",
    14 => "I share data to increase the chances of getting cited.",
    15 => "I share data to enhance the credibility of my research.",
    16 => "I share data to encourage others to use and engage in research collaborative efforts.",
    17 => "I share data as a commitment to open science practices.",
    18 => "I share not only my research outcomes but also highlights the methodologies and challenges encountered.",
    19 => "I refrain from sharing data due to concerns about potential competition.",
    20 => "I do not share data due to concerns about potential risks to career advancement, as current reward systems do not typically incentivize data sharing.",
    21 => "I do not share data due to no policies that mandate data sharing.",
    22 => "I chose not to share data because the effort required to clean it up was too burdensome.",
    23 => "I do not share data due to size of datasets prohibited sharing.",
    24 => "I refrain from sharing data due to the nature of the data, such as its confidentiality and national security implications, which prohibited sharing.",
    25 => "In the research paper that I co-authored, I made significant contributions to writing the paper.",
    26 => "In the research paper that I co-authored, my contribution involved reviewing the literature.",
    27 => "In the research paper that I co-authored, I played a role in editing the paper.",
    28 => "In research paper that I co-authored, I contributed to conducting the fieldwork.",
    29 => "In research paper that I co-authored, I contributed to analysing the data.",
    30 => "In research paper that I co-authored, I contributed to finding funds for the research.",
    31 => "In the research paper that I co-authored, I played a role in securing funds for open access publishing (APC).",
    32 => "In the research paper that I co-authored, I contributed to the production or collection of data.",
    33 => "I acknowledge the support of funder(s) for their financial contribution to the paper I authored.",
    34 => "I declare any potential conflict of interest in the paper I authored.",
    35 => "I declare the use of artificial intelligence (AI) tools in the paper I authored.",
    36 => "I acknowledge the contributions of the reviewers, including [Reviewer Name], in the paper.",
    37 => "I declare that ethical clearance has been obtained and adhered to in the paper I authored.",
    38 => "I declare the contributions of each author, specifying their individual tasks, in the paper I authored",
    39 => "I believe I have an influence on decisions regarding the order of authorship when I co-author.",
    40 => "I am subject to an authorship policy, which determines both authorship status and order in which authors are named.",
    41 => "I am subject to an authorship policy, which designates who can be named as authors of a paper.",
    42 => "I am subject to an authorship policy, which designates the corresponding author.",
    43 => "I am subject to an authorship policy, which designates the first author.",
    44 => "Publishing in an open-access journal has enhanced my visibility and discoverability.",
    45 => "Publishing in an open access journal significantly expanded my potential audience.",
    46 => "Participating in open access publishing has increased my opportunities for networking and connectivity.",
    47 => "Participating in open access publishing has increased my opportunities for collaboration.",
    48 => "Participating in open access publishing has increased my impact through increased downloads, reads, citations, and social media mentions.",
    49 => "Publishing in open access journals offers me speedy publication and reduced turnaround time.",
    50 => "Publishing in open access journals meets my university's compliance requirements and satisfies funders.",
    51 => "Open access publishing expedites the advancement of my scientific progress.",
    52 => "I actively sharing my research findings through open-access platforms enhances transparency and accessibility in scholarly publishing.",
    53 => "I believe that the quality of papers published as open access was subpar.",
    54 => "I perceive that publishing papers as open access was associated with lower prestige and status.",
    55 => "I believe that the cost of publishing papers as open access was prohibitively expensive.",
    56 => "Publishing papers as open access exposed me to risks concerning career advancement and reputation.",
    57 => "I believe that open access publishing is more susceptible to plagiarism",
    58 => "I believe that open access publishing exposes researchers to too many probable, possible and potential predatory journals.",
    59 => "As a reviewer, I prefer the 'single-blind' model where the author does not know the identities of the reviewers.",
    60 => "As a reviewer, I prefer the 'double-blind' model where both the reviewers and authors do not know each other's identities.",
    61 => "As a reviewer, I prefer the 'triple-blind' model, where not only are authors and reviewers blind to each other's identities, but editors are also unaware of the identities of both.",
    62 => "As a reviewer, I prefer the 'open identities' model where the reviewer's name is disclosed and published.",
    63 => "As a reviewer, I prefer the 'open reports' model, where the content of the review is made public.",
    64 => "As a reviewer, I prefer a model where papers are reviewed after publication.",
    65 => "Embracing open peer review practices and connecting with peers on social media platforms showcase my dedication to transparency in the scholarly publishing landscape.",
    66 => "My research team members include both genders (male and female).",
    67 => "I collaborate with researchers from various international locations as co-authors.",
    68 => "I collaborate with colleagues within my department as co-authors.",
    69 => "I collaborate with individuals within my discipline as co-authors.",
    70 => "I collaborate with individuals from cross-disciplinary backgrounds as co-authors.",
    71 => "Engaging in collaborative projects and fostering connections with fellow researchers exemplify my commitment to openness in scholarly communication.",
    72 => "I make sure my methodology is detail enough for reproducibility.",
    73 => "I describe the limitations of my research and any uncertainties in my results or areas that need more exploration or further investigation.",
    74 => "I am willing to disclose research processes and outcomes on demand when requested by publishers or public.",
    75 => "I submit my research as preprints before formal peer-reviewed publication",
    76 => "I exclusively upload my preprints to a trusted preprint server.",
    77 => "I prioritize sharing draft versions of my research on preprint servers.",
    78 => "I received feedback on my preprints that influenced the final version of my published work.",
    79 => "I have produced a high-quality piece intended for publication in a preprint to offer readers reliable information, considering that this version has not yet undergone peer review.",
    80 => "I have experienced numerous advantages by publishing my work as a preprint, such as achieving highest citation rates.",
    81 => "I believe that a preprint is an alternative to or a replacement for a traditional publication.",
    82 => "Preprints play a crucial role in promoting open science and ensuring the high quality and integrity of scholarly publishing.",
    83 => "I believe that making research results available rapidly and publicly can risk quality and reproducibility, as evidenced by the number of retractions of preprints and final versions of papers.",
    84 => "I believe that preprints offer researchers the opportunity to maintain copyright over their work, promote wide dissemination, encourage criticism and critical thinking.",
    85 => "Preprints can serve as a contributing factor in evaluating one's research Key Performance Indicator (KPI) related to publications."
];

$demographic_questions = [
    'gender' => [
        'text' => "1. What is your gender identity?",
        'type' => 'select',
        'options' => ['Male', 'Female', 'Non-binary', 'Prefer not to say']
    ],
    'discipline' => [
        'text' => "2. In which discipline or field do you categorize yourself?",
        'type' => 'text'
    ],
    'age' => [
        'text' => "3. What is your age?",
        'type' => 'number'
    ],
    'degree' => [
        'text' => "4. What is the highest degree you have completed?",
        'type' => 'select',
        'options' => ['Bachelor', 'Master', 'PhD', 'Other']
    ],
    'position' => [
        'text' => "5. Which academic position best applies to you?",
        'type' => 'select', // Assuming select, or could be text if user prefers
        'options' => ['Professor', 'Associate Professor', 'Lecturer', 'Researcher', 'Student', 'Other']
    ],
    'institution' => [
        'text' => "7. Which is your institution? Name it.",
        'type' => 'text'
    ],
    'experience_years' => [
        'text' => "8. How long have you been engaged in research?",
        'type' => 'select',
        'options' => ['Less than 1 year', '1-5 years', '6-10 years', 'More than 10 years']
    ],
    'papers_count' => [
        'text' => "9. What is the total number of papers that you have published in the last five years?",
        'type' => 'number'
    ]
];
