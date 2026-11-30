<?php

/*
| Data for /xjmu-facts-and-sources and /llms.txt.
| Every fact is already published on xjmu.online or was confirmed by the owner (see docs/SEO_KEYWORDS.md).
| 'status' says how each fact is known: 'official' (a government or registry page publishes it), 'owner' (confirmed by
| XJMU admissions) or 'stated' (stated by XJMU; verify it with the body that decides). Never add a fact without a status.
| Update 'checked' when the facts are re-read.
*/
return [
    'checked' => '2026-12-01',
    'title' => 'XJMU Facts and Sources 2027 | MBBS in China',
    'description' => 'Verified facts about MBBS at Xinjiang Medical University: MOE listing, WHO WDOMS, ECFMG, fees, intake and eligibility, each with its source and how it is known.',
    'answer' => 'Xinjiang Medical University (XJMU), in Urumqi, is on China\'s Ministry of Education list of 43 universities approved to enrol international MBBS students (notice of 1 June 2026, 60 seats). The MBBS is six years including a one-year internship, taught in English, with intakes in March and September 2027. The first-year package is ¥49,950 (about US$7,000).',
    'status_labels' => [
        'official' => 'Official source',
        'owner' => 'Confirmed by XJMU admissions',
        'stated' => 'Stated by XJMU, verify with the body named',
    ],
    'facts' => [
        ['University', 'Xinjiang Medical University (XJMU), Urumqi, Xinjiang, China. Public university.', 'stated', 'https://xjmu.online/about'],
        ['MOE listing', 'One of the 43 universities approved to enrol international MBBS students in the Ministry of Education notice 教外司来〔2026〕94号 of 1 June 2026, with 60 seats.', 'official', 'https://www.moe.gov.cn/'],
        ['WHO directory', 'Listed in the World Directory of Medical Schools (WDOMS).', 'stated', 'https://www.wdoms.org/'],
        ['ECFMG', 'Eligible: graduates can apply for ECFMG certification, the route to the USMLE.', 'owner', 'https://www.ecfmg.org/'],
        ['Degree', 'MBBS (Clinical Medicine). Six years including a one-year clinical internship.', 'stated', 'https://xjmu.online/mbbs'],
        ['Language', 'Taught in English. HSK-4 Chinese is required by graduation to support clinical rotations.', 'owner', 'https://xjmu.online/hsk-requirement-for-mbbs-in-china'],
        ['Eligibility', 'High-school diploma with at least 60% aggregate in Physics, Chemistry and Biology; aged 18 to 35; medically fit.', 'stated', 'https://xjmu.online/mbbs-in-china-eligibility-2027'],
        ['Intakes', 'March (Spring) and September (Fall) 2027.', 'stated', 'https://xjmu.online/mbbs-in-china-admission-calendar-2027'],
        ['Fees, 2027', 'First-year package ¥49,950 (about US$7,000), covering processing, tuition, hostel, visa, insurance, medical, JW202 letter and airport pickup. Each later year ¥35,950. Six years in total ¥229,700. Unchanged from 2026.', 'owner', 'https://xjmu.online/mbbs-in-china-fees-2027'],
        ['Pakistan (PMDC)', 'XJMU states that it is recognised by PMDC. PMDC sets its own rules for the National Registration Exam, so read its current public notices before you apply.', 'stated', 'https://pmdc.pk/'],
        ['India (NMC)', 'XJMU states that it is recognised by the NMC. The NMC sets its own conditions for foreign medical graduates, so confirm them with the NMC.', 'stated', 'https://www.nmc.org.in/'],
    ],
    'sources' => [
        ['Ministry of Education of China', 'https://www.moe.gov.cn/', 'Publishes the list of universities approved to enrol international MBBS students.'],
        ['World Directory of Medical Schools', 'https://www.wdoms.org/', 'The WHO-linked directory of recognised medical schools.'],
        ['ECFMG', 'https://www.ecfmg.org/', 'Decides who may apply for certification and the USMLE.'],
        ['Pakistan Medical and Dental Council', 'https://pmdc.pk/', 'Decides who may sit the National Registration Exam in Pakistan.'],
        ['National Medical Commission (India)', 'https://www.nmc.org.in/', 'Sets the rules for foreign medical graduates in India.'],
        ['Study in China (cas.moe)', 'https://cas.moe/', 'Our consultancy partner for applicants.'],
    ],
    'faqs' => [
        ['Is Xinjiang Medical University approved for international MBBS students?', 'Yes. It is on the Ministry of Education list of 43 universities approved to enrol international MBBS students (notice of 1 June 2026), with 60 seats.'],
        ['Is XJMU ECFMG eligible?', 'Yes. XJMU admissions confirm that graduates can apply for ECFMG certification, which is the route to the USMLE. Check ecfmg.org for the current rules.'],
        ['How much does MBBS at XJMU cost in 2027?', 'The first-year package is ¥49,950 (about US$7,000). Each later year is ¥35,950. The six-year total is ¥229,700. The fees are unchanged from 2026.'],
        ['Is the XJMU degree recognised in Pakistan and India?', 'XJMU states that it is recognised by PMDC and the NMC. Each council sets its own conditions for foreign graduates, so confirm the current rules with the council before you apply.'],
        ['When can I apply?', 'There are two intakes in 2027, March (Spring) and September (Fall). Apply through the admissions portal at xjmu.online.'],
    ],
];
