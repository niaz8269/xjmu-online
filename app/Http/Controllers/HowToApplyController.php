<?php

namespace App\Http\Controllers;

/** adm-HtApply: the public "How to Apply" page (eligibility, steps, deadlines, document checklist). */
class HowToApplyController extends Controller
{
    public function __invoke()
    {
        return view('pages.adm-htapply', [
            'page_title' => 'How to Apply for MBBS in China | XJMU Application Steps 2027',
            'page_description' => 'Apply for MBBS at Xinjiang Medical University step by step: eligibility, documents, fees and deadlines for the March/Spring and September/Fall intakes.',
            'page_keywords' => 'XJMU how to apply, MBBS application process China, Xinjiang Medical University admission requirements, international student application, MBBS eligibility China, required documents MBBS China',
            'page_url' => 'https://xjmu.online/adm-HtApply',
            'page_image' => 'https://xjmu.online/images/logo.png',
            'body_class' => 'ds-page',
            'page_css' => ['css/design-system.css', 'css/adm-htapply.css'],
        ]);
    }
}
