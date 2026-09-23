@extends('layouts.app')

@section('title', 'Journal — INSIGNIA')

@section('meta_description')
Read INSIGNIA journal stories about custom branding, product design, merch ideas, and business inspiration.
@endsection

@section('content')
<section class="insignia-section insignia-section-dark">
    <div class="container py-5">
        <div class="text-center mb-5">
            <span class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 3px;">
                INSIGNIA Journal
            </span>
            <h1 class="display-4 insignia-serif mt-3 mb-3" style="color: var(--insignia-white);">
                Ideas, stories, and creative inspiration.
            </h1>
            <p style="color: var(--insignia-muted); max-width: 760px; margin: 0 auto; font-size: 17px; line-height: 1.9;">
                Explore thoughtful notes on branding, custom merchandise, gifting, and creating products that leave a lasting impression.
            </p>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <article class="insignia-card p-4 p-lg-5 h-100">
                    <div class="small text-uppercase" style="color: var(--insignia-gold); letter-spacing: 2px; margin-bottom: 12px;">
                        Branding • 5 min read
                    </div>
                    <h2 class="insignia-serif mb-3" style="color: var(--insignia-white);">
                        Why premium branded merch still matters in 2026
                    </h2>
                    <p style="color: var(--insignia-muted); line-height: 1.9;">
                        In a world dominated by digital marketing, physical brand touchpoints continue to create lasting recall.
                        A well-designed product, thoughtful packaging, and a memorable logo can turn an ordinary interaction into a meaningful brand moment.
                    </p>
                    <p style="color: var(--insignia-muted); line-height: 1.9;">
                        Businesses that invest in custom merchandise often see stronger engagement, better recall, and more authentic connections with customers and teams.
                        The right product doesn't just carry your name — it tells your story.
                    </p>
                    <p style="color: var(--insignia-muted); line-height: 1.9; margin-bottom: 0;">
                        Whether it's a quality hoodie, a branded notebook, or a premium gift box, the best merch feels intentional and useful.
                        That combination is what turns a product into a lasting impression.
                    </p>
                </article>
            </div>

            <div class="col-lg-4">
                <div class="insignia-card p-4 h-100">
                    <h3 class="insignia-serif mb-3" style="color: var(--insignia-white);">Latest Notes</h3>
                    <ul class="list-unstyled mb-0" style="color: var(--insignia-muted); line-height: 2;">
                        <li>• The value of custom gifting</li>
                        <li>• Product design that sells itself</li>
                        <li>• Team merch that feels premium</li>
                        <li>• Building brand trust through touchpoints</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="insignia-card h-100 p-4">
                    <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">Design</div>
                    <h4 class="insignia-serif mb-3" style="color: var(--insignia-white);">The art of subtle premium branding</h4>
                    <p style="color: var(--insignia-muted); margin-bottom: 0;">Great products feel intentional, refined, and deeply aligned with the brand they represent.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="insignia-card h-100 p-4">
                    <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">Merch</div>
                    <h4 class="insignia-serif mb-3" style="color: var(--insignia-white);">Why gifting builds stronger relationships</h4>
                    <p style="color: var(--insignia-muted); margin-bottom: 0;">Curated items leave a stronger emotional impression than generic promotional handouts.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="insignia-card h-100 p-4">
                    <div class="small text-uppercase mb-3" style="color: var(--insignia-gold); letter-spacing: 2px;">Business</div>
                    <h4 class="insignia-serif mb-3" style="color: var(--insignia-white);">Brand touchpoints that people remember</h4>
                    <p style="color: var(--insignia-muted); margin-bottom: 0;">Every product should feel like an extension of your identity, not just an add-on.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
