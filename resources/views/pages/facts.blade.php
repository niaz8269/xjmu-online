@extends('layouts.site')

@section('content')

<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://xjmu.online/'],
    ['@type' => 'ListItem', 'position' => 2, 'name' => 'XJMU facts and sources', 'item' => $page_url],
]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => $facts['title'], 'description' => $facts['description'], 'url' => $page_url, 'dateModified' => $facts['checked'], 'inLanguage' => 'en', 'about' => ['@type' => 'CollegeOrUniversity', 'name' => 'Xinjiang Medical University', 'url' => 'https://xjmu.online/'], 'speakable' => ['@type' => 'SpeakableSpecification', 'cssSelector' => ['h1', '.facts-answer']]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {!! $faqSchema !!}
  ]
}
</script>

<section class="mbbs-hero">
    <div class="mbbs-hero__bg" role="img" aria-label="Xinjiang Medical University campus"></div>
    <div class="container">
        <span class="ds-eyebrow" style="color:#ffd0d2">Facts and sources</span>
        <h1>Xinjiang Medical University: Facts and Sources for 2027</h1>
        <p class="mbbs-hero__lead">The facts international MBBS applicants ask about most, each with where it comes from and how we know it. Checked {{ $checkedLabel }}.</p>
        <div class="mbbs-hero__cta">
            <a href="{{ get_absolute_url('login') }}" class="ds-btn ds-btn--primary ds-btn--lg">Apply Now</a>
            <a href="{{ get_absolute_url('fees') }}" class="ds-btn ds-btn--ghost-light ds-btn--lg">View Fees</a>
        </div>
    </div>
</section>

<div class="container">
    <nav class="mbbs-crumb" aria-label="breadcrumb">
        <a href="{{ get_absolute_url('index') }}">Home</a> &rsaquo; <span>XJMU facts and sources</span>
    </nav>
</div>

<section class="ds-section" style="padding:1.5rem 0 0">
    <div class="container">
        <div style="max-width:820px; border-inline-start:4px solid var(--ds-red); background:var(--ds-navy-050); border-radius:12px; padding:1.25rem 1.5rem">
            <h2 style="font-size:1.15rem; margin:0 0 .5rem; color:var(--ds-navy)">Quick answer</h2>
            <p class="facts-answer" style="margin:0; line-height:1.75; color:var(--ds-body)">{{ $facts['answer'] }}</p>
        </div>
    </div>
</section>

<section class="ds-section" id="facts">
    <div class="container">
        <div class="ds-section-head ds-section-head--left" style="max-width:820px">
            <span class="ds-eyebrow">The facts</span>
            <h2 class="ds-title">Key facts, with their sources</h2>
        </div>
        <p style="max-width:820px; color:var(--ds-body); line-height:1.8">The last column says how each fact is known. "Official source" means a government or registry publishes it. "Confirmed by XJMU admissions" means the university's admissions office confirmed it to us. "Stated by XJMU" means the university says it, and the body named is the one that decides, so check it there.</p>
        <div class="mbbs-fee-card" style="margin-top:1rem; max-width:1000px">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <caption style="caption-side:top; padding:.75rem 1rem; font-weight:600; color:var(--ds-navy)">XJMU facts for 2027 intakes (checked {{ $checkedLabel }})</caption>
                    <thead><tr><th scope="col">Topic</th><th scope="col">Fact</th><th scope="col">How we know</th><th scope="col">Source</th></tr></thead>
                    <tbody>
                        @foreach ($facts['facts'] as [$topic, $text, $status, $url])
                        <tr>
                            <th scope="row">{{ $topic }}</th>
                            <td>{{ $text }}</td>
                            <td>{{ $facts['status_labels'][$status] }}</td>
                            <td><a href="{{ $url }}" @if (!str_starts_with($url, 'https://xjmu.online')) rel="noopener" target="_blank" @endif>{{ preg_replace('#^https://(www\.)?#', '', rtrim($url, '/')) }}</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<section class="ds-section ds-section--soft" id="sources">
    <div class="container">
        <div class="ds-section-head ds-section-head--left" style="max-width:820px">
            <span class="ds-eyebrow">Check it yourself</span>
            <h2 class="ds-title">Official sources</h2>
        </div>
        <ul class="mbbs-reqs" style="max-width:820px">
            @foreach ($facts['sources'] as [$name, $url, $note])
            <li><i class="fas fa-check-circle"></i> <a href="{{ $url }}" rel="noopener" target="_blank">{{ $name }}</a>: {{ $note }}</li>
            @endforeach
        </ul>
        <p style="max-width:820px; color:var(--ds-muted); font-size:.9rem; margin-top:1rem">Rules and lists change. Before you pay any fee, confirm the points that matter to you on the official site above. If something here is out of date, tell us through the <a href="{{ get_absolute_url('contact') }}">contact page</a> and we will correct it.</p>
    </div>
</section>

<section class="ds-section" id="faq">
    <div class="container">
        <div class="ds-section-head"><span class="ds-eyebrow">FAQ</span><h2 class="ds-title">Frequently asked questions</h2></div>
        <div class="mbbs-faq-wrap">
            @foreach ($facts['faqs'] as $f)
            <details class="ds-faq">
                <summary>{{ $f[0] }}</summary>
                <div class="ds-faq__body">{{ $f[1] }}</div>
            </details>
            @endforeach
        </div>
    </div>
</section>

@endsection
