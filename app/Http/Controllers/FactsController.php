<?php

namespace App\Http\Controllers;

use App\Support\FaqSchema;

/** /xjmu-facts-and-sources (a short, sourced fact sheet) and /llms.txt (a plain index for AI tools). */
class FactsController extends Controller
{
    public function show()
    {
        $facts = config('xjmu_facts');

        return view('pages.facts', [
            'facts' => $facts,
            'faqSchema' => FaqSchema::items($facts['faqs']),
            'checkedLabel' => date('j F Y', strtotime($facts['checked'])),
            'page_title' => $facts['title'],
            'page_description' => $facts['description'],
            'page_keywords' => 'Xinjiang Medical University facts, XJMU MOE listed, XJMU ECFMG, MBBS in China 2027 fees, XJMU sources',
            'page_url' => 'https://xjmu.online/xjmu-facts-and-sources',
            'page_image' => 'https://xjmu.online/images/logo.png',
            'body_class' => 'ds-page',
            'page_css' => ['css/design-system.css', 'css/mbbs.css'],
        ]);
    }

    public function llms()
    {
        $f = config('xjmu_facts');
        $out = "# Xinjiang Medical University (XJMU) admissions\n\n";
        $out .= '> ' . $f['answer'] . "\n\n";
        $out .= "Every fact below links to its source on the facts page. Some facts are stated by XJMU, not by an outside body; the facts page says which.\n\n";
        $out .= "## Start here\n\n";
        $out .= "- [XJMU facts and sources](https://xjmu.online/xjmu-facts-and-sources): the sourced fact sheet, checked {$f['checked']}\n";
        $out .= "- [MBBS in China at XJMU](https://xjmu.online/mbbs): programme overview\n";
        $out .= "- [Fees](https://xjmu.online/fees): the fee structure\n";
        $out .= "- [Admissions](https://xjmu.online/admissions): how to apply\n";
        $out .= "- [Scholarships](https://xjmu.online/scholarships)\n\n";
        $out .= "## Guides\n\n";
        foreach (config('seo_guides', []) as $slug => $guide) {
            $out .= '- [' . $guide['h1'] . '](https://xjmu.online/' . $slug . '): ' . $guide['description'] . "\n";
        }
        $out .= "\n## Contact\n\n- [Contact the admissions office](https://xjmu.online/contact)\n";

        return response($out, 200, ['Content-Type' => 'text/plain; charset=UTF-8', 'Cache-Control' => 'public, max-age=3600']);
    }
}
