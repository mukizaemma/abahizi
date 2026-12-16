{{-- Impact page: headline figure + supporting stats, journey timeline, featured report. --}}
@php
    use App\Support\ImpactStats;
    use App\Support\SiteCopy;

    $stats = array_values(ImpactStats::items($about ?? null));
    $featuredIndex = max(1, min(count($stats), (int) SiteCopy::get('impact_headline_stat'))) - 1;
    $featured = $stats[$featuredIndex] ?? null;
    $supporting = array_values(array_filter($stats, fn ($k) => $k !== $featuredIndex, ARRAY_FILTER_USE_KEY));

    $milestones = [];
    foreach (preg_split('/\r\n|\r|\n/', SiteCopy::get('impact_timeline')) ?: [] as $line) {
        $parts = array_map('trim', explode('|', $line, 3));
        if (($parts[0] ?? '') === '' || ($parts[1] ?? '') === '') {
            continue;
        }
        $milestones[] = ['when' => $parts[0], 'title' => $parts[1], 'text' => $parts[2] ?? ''];
    }

    $report = ($hubReportImage ?? null);
    $reportCover = null;
    if ($report && ($report->images ?? collect())->isNotEmpty()) {
        $reportCover = $report->images->first()->imageUrl();
    }
    $reportPdf = $report ? $report->pdfUrl() : null;
    $reportSummary = $report
        ? trim(strip_tags(html_entity_decode((string) ($report->highlight_message ?: $report->description))))
        : '';
@endphp

@if($featured)
<section class="lh-headline" aria-labelledby="lh-headline-value">
    <div class="container">
        <div class="lh-headline__grid">
            <div class="lh-headline__main">
                <p class="lh-headline__eyebrow">{{ SiteCopy::get('impact_headline_eyebrow') }}</p>
                <p class="lh-headline__value" id="lh-headline-value">{{ ImpactStats::display((string) $featured['value']) }}</p>
                <p class="lh-headline__label">{{ $featured['label'] }}</p>
                <p class="lh-headline__text">{{ SiteCopy::get('impact_headline_text') }}</p>
            </div>
            @if($supporting !== [])
                <dl class="lh-headline__stats">
                    @foreach($supporting as $stat)
                        <div class="lh-headline__stat">
                            <dt>{{ $stat['label'] }}</dt>
                            <dd>{{ ImpactStats::display((string) $stat['value']) }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif
        </div>
    </div>
</section>
@endif

@if($milestones !== [])
<section class="lh-journey" aria-labelledby="lh-journey-title">
    <div class="container">
        <header class="lh-journey__head">
            <p class="lh-model__eyebrow">{{ SiteCopy::get('impact_timeline_eyebrow') }}</p>
            <h2 id="lh-journey-title" class="lh-model__title">{{ SiteCopy::get('impact_timeline_title') }}</h2>
        </header>
        <ol class="lh-journey__list">
            @foreach($milestones as $m)
                <li class="lh-journey__item">
                    <span class="lh-journey__when">{{ $m['when'] }}</span>
                    <span class="lh-journey__dot" aria-hidden="true"></span>
                    <div class="lh-journey__body">
                        <h3 class="lh-journey__title">{{ $m['title'] }}</h3>
                        @if($m['text'] !== '')
                            <p class="lh-journey__text">{{ $m['text'] }}</p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
@endif

@if($report)
<section class="lh-report" aria-labelledby="lh-report-title">
    <div class="container">
        <article class="lh-report__card">
            <div class="lh-report__cover{{ $reportCover ? '' : ' lh-report__cover--plain' }}">
                @if($reportCover)
                    <img src="{{ $reportCover }}" alt="{{ $report->heading }}" loading="lazy" decoding="async">
                @else
                    <span class="lh-report__cover-title" aria-hidden="true">{{ $report->heading }}</span>
                @endif
            </div>
            <div class="lh-report__body">
                <p class="lh-report__eyebrow">{{ SiteCopy::get('impact_report_eyebrow') }}</p>
                <h2 id="lh-report-title" class="lh-report__title">{{ $report->heading }}</h2>
                @if($reportSummary !== '')
                    <p class="lh-report__text">{{ \Illuminate\Support\Str::limit($reportSummary, 260, '…') }}</p>
                @endif
                <div class="lh-report__actions">
                    @if($reportPdf)
                        <a href="{{ $reportPdf }}" class="lh-btn lh-btn--primary" target="_blank" rel="noopener">
                            <i class="far fa-arrow-down-to-line me-2" aria-hidden="true"></i>{{ SiteCopy::get('impact_report_cta') }}
                        </a>
                    @endif
                    <a href="{{ route('impactReports') }}" class="lh-path__link">{{ SiteCopy::get('impact_report_all') }} <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </article>
    </div>
</section>
@endif
