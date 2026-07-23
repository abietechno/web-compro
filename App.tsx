import React, { useState, useEffect } from 'react';
import { Page } from './types';
import { translations } from './konten';
import { useSEO } from './hooks/useSEO';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import * as SolidIcons from '@fortawesome/free-solid-svg-icons';

import Header from './components/Header';
import Footer from './components/Footer';
import FloatingButton from './components/FloatingButton';
import CtaBanner from './components/CtaBanner';
import BottomNav from './components/BottomNav';

import Home from './pages/Home';
import ServicesPage from './pages/ServicesPage';
import Products from './pages/Products';
import Projects from './pages/Projects';
import Company from './pages/Company';
import ContactUs from './pages/ContactUs';
import ServiceDetail from './pages/ServiceDetail';

export type Language = 'id' | 'en';

// ─── Path routing ────────────────────────────────────────────────────────────
// Static pages
const STATIC_PATH_MAP: Record<string, Page> = {
    '/':          Page.Home,
    '/beranda':   Page.Home,
    '/layanan':   Page.Services,
    '/produk':    Page.Products,
    '/proyek':    Page.Projects,
    '/portfolio': Page.Products, // Redirect fallback
    '/tentang':   Page.Company,
    '/kontak':    Page.Contact,
    '/blog':      Page.Blog,
};

const PAGE_TO_PATH: Partial<Record<Page, string>> = {
    [Page.Home]:     '/',
    [Page.Services]: '/layanan',
    [Page.Products]: '/produk',
    [Page.Projects]: '/proyek',
    [Page.Company]:  '/tentang',
    [Page.Contact]:  '/kontak',
    [Page.Blog]:     '/blog',
};

// Extract slug from path like /layanan/sistem-parkir → "sistem-parkir"
function getSlugFromPath(pathname: string): string | null {
    const m = pathname.match(/^\/layanan\/(.+)$/);
    return m ? decodeURIComponent(m[1]) : null;
}

function getPageFromPath(): Page {
    const pathname = window.location.pathname || '/';
    if (getSlugFromPath(pathname)) return Page.ServiceDetail;
    return STATIC_PATH_MAP[pathname] ?? Page.Home;
}

const API_URL = import.meta.env.PROD
    ? '/backend/api/index.php'
    : '/bintanglima/backend/api/index.php';

const App: React.FC = () => {
    const [currentPage, setCurrentPage]   = useState<Page>(getPageFromPath);
    const [currentSlug, setCurrentSlug]   = useState<string>(() => getSlugFromPath(window.location.pathname || '/') || '');
    const [language, setLanguage]         = useState<Language>('id');
    const [apiData, setApiData]           = useState<any>(null);
    const [apiLoading, setApiLoading]     = useState(true);

    // Sync pathname when page changes
    useEffect(() => {
        let path = PAGE_TO_PATH[currentPage] ?? '/';
        if (currentPage === Page.ServiceDetail && currentSlug) {
            path = `/layanan/${currentSlug}`;
        }
        if (window.location.pathname !== path) {
            window.history.pushState(null, '', path);
        }
    }, [currentPage, currentSlug]);

    // Handle back/forward
    useEffect(() => {
        const onPopState = () => {
            const pathname = window.location.pathname || '/';
            const slug = getSlugFromPath(pathname);
            if (slug) {
                setCurrentSlug(slug);
                setCurrentPage(Page.ServiceDetail);
            } else {
                setCurrentPage(getPageFromPath());
                setCurrentSlug('');
            }
        };
        window.addEventListener('popstate', onPopState);
        return () => window.removeEventListener('popstate', onPopState);
    }, []);

    const fetchContent = (lang: Language, showLoading = true) => {
        if (showLoading) setApiLoading(true);
        fetch(`${API_URL}?path=content&lang=${lang}&_=${Date.now()}`, { cache: 'no-store' })
            .then(res => res.ok ? res.json() : null)
            .then(json => { setApiData(json); setApiLoading(false); })
            .catch(() => { setApiData(null); setApiLoading(false); });
    };

    useEffect(() => { fetchContent(language, true); }, [language]);

    useEffect(() => {
        const onFocus = () => fetchContent(language, false);
        window.addEventListener('focus', onFocus);
        return () => window.removeEventListener('focus', onFocus);
    }, [language]);

    const baseT = translations[language];
    const t = buildT(baseT, apiData);

    useSEO(currentPage, t, language);

    // Navigate — supports both Page enum and slug string
    const handleNavigate = (page: Page, slug?: string) => {
        if (slug) {
            setCurrentSlug(slug);
            setCurrentPage(Page.ServiceDetail);
        } else {
            setCurrentSlug('');
            setCurrentPage(page);
        }
        window.scrollTo(0, 0);
    };

    const renderPage = () => {
        switch (currentPage) {
            case Page.Home:          return <Home onNavigate={handleNavigate} t={t} language={language} />;
            case Page.Services:      return <ServicesPage onNavigate={handleNavigate} t={t} />;
            case Page.Products:      return <Products t={t} />;
            case Page.Projects:      return <Projects t={t} />;
            case Page.Company:       return <Company t={t} language={language} />;
            case Page.Contact:       return <ContactUs t={t} language={language} />;
            case Page.ServiceDetail: return <ServiceDetail slug={currentSlug} t={t} />;
            default:                 return <Home onNavigate={handleNavigate} t={t} language={language} />;
        }
    };

    if (apiLoading) {
        return (
            <div className="min-h-screen bg-gray-100 flex items-center justify-center">
                <div className="text-center">
                    <div className="w-10 h-10 border-4 border-gray-800 border-t-transparent rounded-full animate-spin mx-auto mb-3"></div>
                    <p className="text-gray-500 text-sm">Memuat konten...</p>
                </div>
            </div>
        );
    }

    return (
        <div className="bg-menara-light-200 font-sans text-menara-dark-800">
            <Header currentPage={currentPage} onNavigate={handleNavigate} language={language} setLanguage={setLanguage} t={t} />
            <main key={`${currentPage}-${currentSlug}-${language}`}>
                {renderPage()}
                {currentPage !== Page.Contact && <CtaBanner onNavigate={handleNavigate} t={t} />}
            </main>
            <Footer onNavigate={handleNavigate} t={t} language={language} />
            <FloatingButton t={t} language={language} />
            <BottomNav currentPage={currentPage} onNavigate={handleNavigate} t={t} />
        </div>
    );
};

// Helper to get FontAwesome icon dynamically
const getIcon = (iconName: string, baseServices: any[]) => {
    if (!iconName) return baseServices[0]?.icon;
    const faIcon = (SolidIcons as any)[iconName];
    if (faIcon) {
        return <FontAwesomeIcon icon={faIcon} />;
    }
    return baseServices[0]?.icon;
};

// ─── buildT ──────────────────────────────────────────────────────────────────
function buildT(baseT: any, api: any): any {
    if (!api) return baseT;

    // Build servicesMenuData dari API — pakai slug sebagai identifier, bukan Page enum
    const servicesMenuData = (api.services ?? []).map((s: any) => ({
        slug:        s.slug,
        page:        Page.ServiceDetail,  // semua service detail pakai page yang sama
        label:       s.label,
        description: s.description,
        icon:        getIcon(s.icon_name, baseT.servicesMenuData),
        imageUrl:    s.image_url,
    }));

    // serviceDetails keyed by slug
    const serviceDetails: Record<string, any> = { ...baseT.serviceDetails };
    (api.services ?? []).forEach((s: any) => {
        serviceDetails[s.slug] = {
            title:       s.label,
            description: s.description,
            imageUrl:    s.image_url,
            features:    s.features    ?? [],
            portfolio:   serviceDetails[s.slug]?.portfolio ?? [],
            gallery:     s.gallery     ?? [],
            featCards:   s.feat_cards  ?? [],
        };
    });

    return {
        ...baseT,
        companyProfile: { ...baseT.companyProfile, ...(api.companyProfile ?? {}) },
        home: {
            ...baseT.home,
            heroTitle:    api.heroTitle    || baseT.home.heroTitle,
            heroSubtitle: api.heroSubtitle || baseT.home.heroSubtitle,
            ...(api.homeTexts ? {
                latestPortfolioTitle:     api.homeTexts.latestPortfolioTitle     || baseT.home.latestPortfolioTitle,
                latestPortfolioSubtitle:  api.homeTexts.latestPortfolioSubtitle  || baseT.home.latestPortfolioSubtitle,
                featuredServicesTitle:    api.homeTexts.featuredServicesTitle    || baseT.home.featuredServicesTitle,
                featuredServicesSubtitle: api.homeTexts.featuredServicesSubtitle || baseT.home.featuredServicesSubtitle,
                aboutTitle:               api.homeTexts.aboutTitle               || baseT.home.aboutTitle,
                testimonialsTitle:        api.homeTexts.testimonialsTitle        || baseT.home.testimonialsTitle,
                testimonialsSubtitle:     api.homeTexts.testimonialsSubtitle     || baseT.home.testimonialsSubtitle,
                viewAllProjectsBtn:       api.homeTexts.viewAllProjectsBtn       || baseT.home.viewAllProjectsBtn,
                moreAboutUsBtn:           api.homeTexts.moreAboutUsBtn           || baseT.home.moreAboutUsBtn,
                exploreServicesBtn:       api.homeTexts.exploreServicesBtn       || baseT.home.exploreServicesBtn,
                viewPortfolioBtn:         api.homeTexts.viewPortfolioBtn         || baseT.home.viewPortfolioBtn,
                chatProductBtn:           api.homeTexts.chatProductBtn           || 'Tanya Produk',
            } : {}),
        },
        cta: {
            ...baseT.cta,
            ...(api.ctaTexts ? {
                title:    api.ctaTexts.title    || baseT.cta?.title,
                subtitle: api.ctaTexts.subtitle || baseT.cta?.subtitle,
                button:   api.ctaTexts.button   || baseT.cta?.button,
            } : {}),
        },
        ui: {
            ...baseT.ui,
            ...(api.uiLabels ? {
                contactConsultant: api.uiLabels.contactConsultant || baseT.ui.contactConsultant,
                viewDetails:       api.uiLabels.viewDetails       || baseT.ui.viewDetails,
                learnMore:         api.uiLabels.learnMore         || baseT.ui.learnMore,
                allRightsReserved: api.uiLabels.allRightsReserved || baseT.ui.allRightsReserved,
                services:          api.uiLabels.services          || baseT.ui.services,
                company:           api.uiLabels.company           || baseT.ui.company,
            } : {}),
        },
        floatingButton: {
            ...baseT.floatingButton,
            whatsappMessage: api.whatsappMessage || baseT.floatingButton.whatsappMessage,
        },
        // servicesMenuData — dari API, semua pakai slug-based navigation
        servicesMenuData: servicesMenuData.length > 0 ? servicesMenuData : baseT.servicesMenuData,
        navItems: baseT.navItems.map((item: any) =>
            item.subMenu !== undefined
                ? { ...item, subMenu: servicesMenuData.length > 0 ? servicesMenuData : item.subMenu }
                : item
        ),
        portfolioData:  (api.productsData  ?? []).length > 0 ? api.productsData  : baseT.portfolioData,
        productsData:   (api.productsData  ?? []).length > 0 ? api.productsData  : (baseT.productsData ?? []),
        projectsData:   (api.projectsData  ?? []).length > 0 ? api.projectsData  : (baseT.projectsData ?? []),
        testimonials:   (api.testimonials   ?? []).length > 0 ? api.testimonials   : baseT.testimonials,
        teamMembers:    (api.teamMembers    ?? []).length > 0 ? api.teamMembers    : baseT.teamMembers,
        salesContacts:  (api.salesContacts  ?? []).length > 0 ? api.salesContacts  : baseT.salesContacts,
        serviceDetails,
    };
}

export default App;
