<?php

// SEO overrides for individual blog posts, applied in code so the blog rows in the database stay untouched.
// 'title' / 'description' replace the <title> and meta description only (the visible H1 and article are unchanged).
// 'guides' => true adds a short "Planning for 2027?" box under the article, linking to the keyword guides (config/seo_guides.php).
return [
    'posts' => [
        'advantages-of-studying-mbbs-in-china-for-international-students-complete-2026-guide' => [
            'title' => 'Study Medicine in China: Advantages for International Students',
            'description' => 'Why study medicine in China as an international student? MOE-approved universities, English-medium teaching, affordable fees and a 6-year programme. See the 2027 guide.',
            'guides' => true,
        ],
        // 2027 edition of the same post (added 17 Nov 2026): same wording, year changed; keeps the 2026 post untouched.
        'advantages-of-studying-mbbs-in-china-for-international-students-complete-2027-guide' => [
            'title' => 'Study Medicine in China 2027: Advantages for International Students',
            'description' => 'Why study medicine in China in 2027? MOE-approved universities, English-medium teaching, affordable fees and a 6-year programme. See the 2027 guide and the MOE list.',
            'guides' => true,
        ],
    ],
];
