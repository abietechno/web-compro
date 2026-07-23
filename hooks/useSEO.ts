import { useEffect } from 'react';
import { Page } from '../types';

// Map Page enum → page_key yang dipakai di database
const PAGE_KEY: Partial<Record<Page, string>> = {
    [Page.Home]:             'home',
    [Page.Services]:         'services',
    [Page.Portfolio]:        'portfolio',
    [Page.Company]:          'company',
    [Page.Contact]:          'contact',
    [Page.InteriorDesign]:   'interior-design',
    [Page.Construction]:     'construction',
    [Page.Architecture]:     'architecture',
    [Page.CustomFurniture]:  'custom-furniture',
    [Page.ProjectManagement]:'project-management',
    [Page.LandscapeDesign]:  'landscape',
};

function setMeta(selector: string, content: string, attr = 'name') {
    let el = document.querySelector(`meta[${attr}="${selector}"]`) as HTMLMetaElement;
    if (!el) {
        el = document.createElement('meta');
        el.setAttribute(attr, selector);
        document.head.appendChild(el);
    }
    el.content = content;
}

function setLink(rel: string, href: string) {
    let el = document.querySelector(`link[rel="${rel}"]`) as HTMLLinkElement;
    if (!el) {
        el = document.createElement('link');
        el.rel = rel;
        document.head.appendChild(el);
    }
    el.href = href;
}

export function useSEO(page: Page, t: any, language: 'id' | 'en') {
    useEffect(() => {
        const profile      = t?.companyProfile    || {};
        const siteSettings = t?.siteSettings      || {};
        const seoPages     = t?.seoPages          || {};

        const siteUrl  = siteSettings.siteUrl  || window.location.origin;
        const siteName = siteSettings.siteName || profile.name || '';

        const key       = PAGE_KEY[page] || 'home';
        const pageSEO   = seoPages[key]  || {};

        // Fallback jika belum ada di database
        const title       = pageSEO.title       || `${siteName}`;
        const description = pageSEO.description || profile.about || '';
        const keywords    = pageSEO.keywords    || '';
        const ogImage     = pageSEO.ogImage     || profile.heroImageUrl || `${siteUrl}/images/og-default.jpg`;
        const pageUrl     = `${siteUrl}${window.location.pathname}`;

        // ── Document title ───────────────────────────
        document.title = title;

        // ── HTML lang ────────────────────────────────
        document.documentElement.lang = language;

        // ── Basic meta ───────────────────────────────
        setMeta('description',            description);
        setMeta('keywords',               keywords);
        setMeta('robots',                 'index, follow');
        setMeta('author',                 siteName);

        // ── Google Verification ──────────────────────
        if (siteSettings.googleVerification) {
            setMeta('google-site-verification', siteSettings.googleVerification);
        }

        // ── Open Graph ───────────────────────────────
        setMeta('og:type',                'website',   'property');
        setMeta('og:site_name',           siteName,    'property');
        setMeta('og:title',               title,       'property');
        setMeta('og:description',         description, 'property');
        setMeta('og:image',               ogImage,     'property');
        setMeta('og:url',                 pageUrl,     'property');
        setMeta('og:locale', language === 'id' ? 'id_ID' : 'en_US', 'property');

        // ── Twitter Card ─────────────────────────────
        setMeta('twitter:card',           'summary_large_image');
        setMeta('twitter:title',          title);
        setMeta('twitter:description',    description);
        setMeta('twitter:image',          ogImage);
        if (siteSettings.twitterHandle) {
            setMeta('twitter:site', siteSettings.twitterHandle);
        }

        // ── Canonical ────────────────────────────────
        setLink('canonical', pageUrl);

        // ── JSON-LD Structured Data ──────────────────
        const existingLd = document.querySelector('script[data-seo="jsonld"]');
        if (existingLd) existingLd.remove();

        const jsonLd: Record<string, any> = {
            '@context':   'https://schema.org',
            '@type':      'LocalBusiness',
            name:         siteName,
            description,
            url:          siteUrl,
            image:        ogImage,
            telephone:    profile.phone  || '',
            email:        profile.email  || '',
            address: {
                '@type':         'PostalAddress',
                streetAddress:   profile.address  || '',
                addressLocality: 'Surabaya',
                addressRegion:   'Jawa Timur',
                addressCountry:  'ID',
            },
            openingHours: 'Mo-Sa 08:00-17:00',
        };

        if (page === Page.Home && t?.servicesMenuData?.length) {
            jsonLd.hasOfferCatalog = {
                '@type': 'OfferCatalog',
                name: 'Layanan',
                itemListElement: t.servicesMenuData.slice(0, 6).map((s: any, i: number) => ({
                    '@type':       'Offer',
                    position:      i + 1,
                    name:          s.label,
                    description:   s.description,
                })),
            };
        }

        const script = document.createElement('script');
        script.type  = 'application/ld+json';
        script.setAttribute('data-seo', 'jsonld');
        script.text  = JSON.stringify(jsonLd, null, 2);
        document.head.appendChild(script);

        // ── Google Analytics ─────────────────────────
        if (siteSettings.googleAnalytics && !document.querySelector(`script[data-ga="${siteSettings.googleAnalytics}"]`)) {
            const gaScript = document.createElement('script');
            gaScript.async = true;
            gaScript.src = `https://www.googletagmanager.com/gtag/js?id=${siteSettings.googleAnalytics}`;
            gaScript.setAttribute('data-ga', siteSettings.googleAnalytics);
            document.head.appendChild(gaScript);

            const gaInit = document.createElement('script');
            gaInit.text = `window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','${siteSettings.googleAnalytics}');`;
            document.head.appendChild(gaInit);
        }

    }, [page, language, t]);
}
