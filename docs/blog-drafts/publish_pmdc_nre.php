<?php
use Illuminate\Support\Facades\DB;

// Adds ONE new blog post (no existing row is changed). Run on the server with:
//   php artisan tinker ~/backups/publish_pmdc_nre.php
// The body is the file docs/blog-drafts/pmdc-nre-2026-foreign-medical-graduates.html (copied next to this script).
$slug = 'pmdc-nre-2026-foreign-medical-graduates-mbbs-in-china';
if (DB::table('blogs')->where('slug', $slug)->exists()) {
    echo "already exists, nothing done\n";
    return;
}
$body = file_get_contents(__DIR__ . '/pmdc-nre-2026-foreign-medical-graduates.html');
$id = DB::table('blogs')->insertGetId([
    'title' => 'PMDC NRE 2026 for MBBS in China Graduates: Step I, Step II and Dates',
    'slug' => $slug,
    'excerpt' => 'What the PM&DC National Registration Exam (NRE) means for Pakistani MBBS in China students: eligibility, structure, the Step II dates announced on 20 November 2026, and PM&DC\'s scam alert. Based on PM&DC\'s own notices.',
    'content' => $body,
    'author_name' => 'XJMU Admissions',
    'author_title' => null,
    'featured_image' => null,
    'category_id' => 2,
    'is_featured' => 0,
    'status' => 'published',
    'views' => 0,
    'meta_description' => 'PM&DC NRE 2026 for foreign medical graduates: Step II dates, who can sit it, exam structure and the PM&DC scam alert, from notices checked 30 Nov 2026.',
    'meta_keywords' => 'PMDC NRE 2026, NRE Step II dates, foreign medical graduates Pakistan, MBBS in China PMDC, NRE registration, PMDC scam alert',
    'published_at' => now()->format('Y-m-d H:i:s'),
    'created_at' => now()->format('Y-m-d H:i:s'),
    'updated_at' => now()->format('Y-m-d H:i:s'),
]);
echo "inserted blog id $id, slug $slug, content length ", strlen($body), "\n";
