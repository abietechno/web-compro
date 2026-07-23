import React, { useState } from 'react';
import { Page } from '../types';
import { Language } from '../App';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faChevronDown } from '@fortawesome/free-solid-svg-icons';

interface HeaderProps {
    currentPage: Page;
    onNavigate: (page: Page, slug?: string) => void;
    language: Language;
    setLanguage: (lang: Language) => void;
    t: any;
}

const PAGE_PATHS: Record<Page, string> = {
    [Page.Home]: '/',
    [Page.Services]: '/layanan',
    [Page.Products]: '/produk',
    [Page.Projects]: '/proyek',
    [Page.Company]: '/tentang',
    [Page.Contact]: '/kontak',
    [Page.Blog]: '/blog',
    [Page.Portfolio]: '/produk',
    [Page.ServiceDetail]: '/layanan',
    // Fallback/Legacy
    //[Page.InteriorDesign]:   '/layanan/desain-interior',
    //[Page.Construction]:     '/layanan/konstruksi',
    //[Page.Architecture]:     '/layanan/arsitektur',
    //[Page.CustomFurniture]:  '/layanan/furnitur-kustom',
    //[Page.ProjectManagement]:'/layanan/manajemen-proyek',
    //[Page.LandscapeDesign]:  '/layanan/landscape',
    //[Page.JasaInstalasi]:    '/layanan/jasa-instalasi',
};

function getPagePath(page: Page, slug?: string): string {
    if (page === Page.ServiceDetail && slug) {
        return `/layanan/${slug}`;
    }
    return PAGE_PATHS[page] || '/';
}

const Header: React.FC<HeaderProps> = ({ currentPage, onNavigate, language, setLanguage, t }) => {
    const [isServicesMenuOpen, setIsServicesMenuOpen] = useState(false);
    const [leaveTimeout, setLeaveTimeout] = useState<ReturnType<typeof setTimeout> | null>(null);
    const [activeIdx, setActiveIdx] = useState(0);

    const services = t.servicesMenuData || [];

    const handleServicesMenuEnter = () => {
        if (leaveTimeout) clearTimeout(leaveTimeout);
        setActiveIdx(0);
        setIsServicesMenuOpen(true);
    };

    const handleServicesMenuLeave = () => {
        const timeout = setTimeout(() => setIsServicesMenuOpen(false), 200);
        setLeaveTimeout(timeout);
    };

    const isServicePage = currentPage === Page.ServiceDetail;

    const getLinkClass = (page: Page) => {
        const isActive = currentPage === page || (page === Page.Services && isServicePage);
        return isActive
            ? 'text-menara-red-700'
            : 'text-menara-dark-700 hover:text-menara-red-700 transition-colors';
    };

    const navigateToService = (service: any) => {
        // Semua service pakai slug-based navigation
        onNavigate(Page.ServiceDetail, service.slug);
        setIsServicesMenuOpen(false);
    };

    const handleNavigate = (page: Page) => {
        onNavigate(page);
        setIsServicesMenuOpen(false);
    };

    const activeService = services[activeIdx];

    return (
        <header className="bg-white/90 backdrop-blur-md shadow-sm sticky top-0 z-40">
            <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                <div className="flex items-center justify-between h-20">
                    {/* Logo */}
                    <div className="flex-shrink-0">
                        <a href={getPagePath(Page.Home)} onClick={(e) => { e.preventDefault(); handleNavigate(Page.Home); }} className="flex items-center gap-3">
                            <img
                                src={t.companyProfile?.logoUrl}
                                alt={`${t.companyProfile?.name} Logo`}
                                className="h-10 w-auto"
                                onError={(e) => { (e.target as HTMLImageElement).style.display = 'none'; }}
                            />
                            <span className="text-xl sm:text-2xl font-extrabold text-menara-dark-900 font-heading tracking-tight">
                                {t.companyProfile?.name}
                            </span>
                        </a>
                    </div>

                    {/* Desktop Nav */}
                    <nav className="hidden lg:flex items-center space-x-8">
                        {(t.navItems || []).map((item: any) => (
                            item.subMenu ? (
                                <div
                                    key={item.label}
                                    className="relative"
                                    onMouseEnter={handleServicesMenuEnter}
                                    onMouseLeave={handleServicesMenuLeave}
                                >
                                    <button
                                        onClick={() => handleNavigate(item.page)}
                                        className={`py-2 text-lg font-bold flex items-center ${getLinkClass(item.page)}`}
                                    >
                                        {item.label}
                                        <FontAwesomeIcon
                                            icon={faChevronDown}
                                            className={`w-4 h-4 ml-2 transition-transform duration-200 ${isServicesMenuOpen ? 'rotate-180' : ''}`}
                                        />
                                    </button>

                                    {/* Megamenu dropdown */}
                                    {isServicesMenuOpen && services.length > 0 && (
                                        <div className="fixed top-20 left-1/2 -translate-x-1/2 mt-3 w-full max-w-5xl rounded-xl shadow-xl bg-white ring-1 ring-black ring-opacity-5 animate-fade-in">
                                            <div className="p-6 grid grid-cols-12 gap-6">
                                                {/* Service list */}
                                                <div className="col-span-4">
                                                    <ul className="space-y-1">
                                                        {services.map((svc: any, idx: number) => (
                                                            <li key={svc.slug || svc.label}>
                                                                <a
                                                                    href={getPagePath(Page.ServiceDetail, svc.slug)}
                                                                    onMouseEnter={() => setActiveIdx(idx)}
                                                                    onClick={(e) => { e.preventDefault(); navigateToService(svc); }}
                                                                    className={`flex items-start p-3 rounded-lg transition-colors w-full text-left ${activeIdx === idx ? 'bg-menara-red-50' : 'hover:bg-gray-50'
                                                                        }`}
                                                                >
                                                                    <div className={`flex-shrink-0 h-9 w-9 flex items-center justify-center rounded-lg mr-3 ${activeIdx === idx ? 'bg-menara-red-100 text-menara-red-700' : 'bg-gray-100 text-gray-500'
                                                                        }`}>
                                                                        {svc.icon}
                                                                    </div>
                                                                    <div>
                                                                        <p className="text-sm font-bold text-menara-dark-800">{svc.label}</p>
                                                                        <p className="text-xs text-menara-dark-500 line-clamp-2 mt-0.5">{svc.description}</p>
                                                                    </div>
                                                                </a>
                                                            </li>
                                                        ))}
                                                    </ul>
                                                </div>

                                                {/* Preview panel */}
                                                <div className="col-span-8">
                                                    {activeService && (
                                                        <a
                                                            href={getPagePath(Page.ServiceDetail, activeService.slug)}
                                                            onClick={(e) => { e.preventDefault(); navigateToService(activeService); }}
                                                            className="bg-gray-50 rounded-xl overflow-hidden h-full flex flex-col cursor-pointer group block"
                                                        >
                                                            <div className="relative h-56 overflow-hidden">
                                                                <img
                                                                    src={activeService.imageUrl}
                                                                    alt={activeService.label}
                                                                    className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                                                />
                                                                <div className="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                                                            </div>
                                                            <div className="p-5 flex-grow">
                                                                <h3 className="text-lg font-bold text-menara-dark-900">{activeService.label}</h3>
                                                                <p className="mt-1 text-sm text-menara-dark-600">{activeService.description}</p>
                                                            </div>
                                                            <div className="px-5 pb-4">
                                                                <span className="font-bold text-menara-red-700 text-sm group-hover:underline">
                                                                    {t.ui?.viewDetails || 'Lihat Detail'} &rarr;
                                                                </span>
                                                            </div>
                                                        </a>
                                                    )}
                                                </div>
                                            </div>
                                        </div>
                                    )}
                                </div>
                            ) : (
                                <a
                                    key={item.label}
                                    href={getPagePath(item.page)}
                                    onClick={(e) => { e.preventDefault(); handleNavigate(item.page); }}
                                    className={`py-2 text-lg font-bold ${getLinkClass(item.page)}`}
                                >
                                    {item.label}
                                </a>
                            )
                        ))}
                    </nav>

                    {/* Language + CTA */}
                    <div className="hidden lg:flex items-center">
                        <div className="text-sm font-bold border-r border-gray-300 mr-4 pr-4">
                            <button
                                onClick={() => setLanguage('id')}
                                className={`transition-colors ${language === 'id' ? 'text-menara-red-700' : 'text-menara-dark-500 hover:text-menara-dark-900'}`}
                            >
                                ID
                            </button>
                            <span className="mx-1 text-gray-300">|</span>
                            <button
                                onClick={() => setLanguage('en')}
                                className={`transition-colors ${language === 'en' ? 'text-menara-red-700' : 'text-menara-dark-500 hover:text-menara-dark-900'}`}
                            >
                                EN
                            </button>
                        </div>
                        <a
                            href={getPagePath(Page.Contact)}
                            onClick={(e) => { e.preventDefault(); handleNavigate(Page.Contact); }}
                            className="px-5 py-2.5 bg-menara-dark-800 text-white font-bold rounded-md hover:bg-menara-dark-700 transition-all duration-300 hover:scale-105 inline-block"
                        >
                            {t.ui?.contactConsultant || 'Hubungi Konsultan'}
                        </a>
                    </div>
                </div>
            </div>
        </header>
    );
};

export default Header;
