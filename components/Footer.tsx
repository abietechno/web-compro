import React from 'react';
import { Page } from '../types';
import { Language } from '../App';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faPhone, faEnvelope, faMapMarkerAlt, faChevronRight } from '@fortawesome/free-solid-svg-icons';

interface FooterProps {
    onNavigate: (page: Page, slug?: string) => void;
    t: any;
    language: Language;
}

const PAGE_PATHS: Record<Page, string> = {
    [Page.Home]:             '/',
    [Page.Services]:         '/layanan',
    [Page.Products]:         '/produk',
    [Page.Projects]:         '/proyek',
    [Page.Company]:          '/tentang',
    [Page.Contact]:          '/kontak',
    [Page.Blog]:             '/blog',
    [Page.Portfolio]:        '/produk',
    [Page.ServiceDetail]:    '/layanan',
    // Fallback/Legacy
    [Page.InteriorDesign]:   '/layanan/desain-interior',
    [Page.Construction]:     '/layanan/konstruksi',
    [Page.Architecture]:     '/layanan/arsitektur',
    [Page.CustomFurniture]:  '/layanan/furnitur-kustom',
    [Page.ProjectManagement]:'/layanan/manajemen-proyek',
    [Page.LandscapeDesign]:  '/layanan/landscape',
    [Page.JasaInstalasi]:    '/layanan/jasa-instalasi',
};

function getPagePath(page: Page, slug?: string): string {
    if (page === Page.ServiceDetail && slug) {
        return `/layanan/${slug}`;
    }
    return PAGE_PATHS[page] || '/';
}

const Footer: React.FC<FooterProps> = ({ onNavigate, t }) => {
    const year    = new Date().getFullYear();
    const profile = t.companyProfile || {};
    const ui      = t.ui || {};

    // Warna dari admin (default dark)
    const bgColor   = profile.footerBgColor   || '#111827';
    const textColor = profile.footerTextColor || '#9ca3af';
    const accentColor = profile.footerAccentColor || '#ef4444';

    return (
        <footer
            className="pb-24 lg:pb-0"
            style={{ backgroundColor: bgColor, color: textColor }}
        >
            {/* Top wave divider */}
            <div className="w-full overflow-hidden leading-none" style={{ marginTop: '-1px' }}>
                <svg viewBox="0 0 1440 40" preserveAspectRatio="none" className="w-full h-8 block" style={{ fill: bgColor }}>
                    <path d="M0,40 L0,20 Q360,0 720,20 Q1080,40 1440,20 L1440,40 Z" />
                </svg>
            </div>

            <div className="container mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-10">
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">

                    {/* Brand col */}
                    <div className="lg:col-span-4">
                        <a
                            href={getPagePath(Page.Home)}
                            onClick={(e) => { e.preventDefault(); onNavigate(Page.Home); }}
                            className="flex items-center gap-3 mb-5 group inline-flex"
                        >
                            {profile.logoUrl && (
                                <img
                                    src={profile.logoUrl}
                                    alt={profile.name || 'Logo'}
                                    className="h-10 w-auto object-contain"
                                    onError={(e) => { (e.target as HTMLImageElement).style.display = 'none'; }}
                                />
                            )}
                            <span className="text-xl font-extrabold tracking-tight" style={{ color: '#ffffff' }}>
                                {profile.name || ''}
                            </span>
                        </a>
                        <p className="text-sm leading-relaxed max-w-xs">
                            {profile.tagline}
                        </p>

                        {/* Contact info */}
                        <div className="mt-6 space-y-3">
                            {profile.address && (
                                <a
                                    href={`https://maps.google.com/?q=${encodeURIComponent(profile.address)}`}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="flex items-start gap-3 text-sm hover:text-white transition-colors group"
                                >
                                    <FontAwesomeIcon icon={faMapMarkerAlt} className="w-4 h-4 mt-0.5 flex-shrink-0" style={{ color: accentColor }} />
                                    <span className="group-hover:underline">{profile.address}</span>
                                </a>
                            )}
                            {profile.phone && (
                                <a href={`tel:${profile.phone}`} className="flex items-center gap-3 text-sm hover:text-white transition-colors">
                                    <FontAwesomeIcon icon={faPhone} className="w-4 h-4 flex-shrink-0" style={{ color: accentColor }} />
                                    <span>{profile.phone}</span>
                                </a>
                            )}
                            {profile.email && (
                                <a href={`mailto:${profile.email}`} className="flex items-center gap-3 text-sm hover:text-white transition-colors">
                                    <FontAwesomeIcon icon={faEnvelope} className="w-4 h-4 flex-shrink-0" style={{ color: accentColor }} />
                                    <span>{profile.email}</span>
                                </a>
                            )}
                        </div>
                    </div>

                    {/* Spacer */}
                    <div className="hidden lg:block lg:col-span-1" />

                    {/* Services col */}
                    <div className="lg:col-span-3">
                        <h3 className="font-bold text-white text-base mb-5 flex items-center gap-2">
                            <span className="w-4 h-0.5 inline-block rounded" style={{ backgroundColor: accentColor }}></span>
                            {ui.services || 'Layanan'}
                        </h3>
                        <ul className="space-y-2.5">
                            {(t.servicesMenuData || []).map((s: any) => (
                                <li key={s.slug || s.page}>
                                    <a
                                        href={getPagePath(Page.ServiceDetail, s.slug)}
                                        onClick={(e) => { e.preventDefault(); onNavigate(Page.ServiceDetail, s.slug); }}
                                        className="flex items-center gap-2 text-sm hover:text-white transition-colors group"
                                    >
                                        <FontAwesomeIcon icon={faChevronRight} className="w-2.5 h-2.5 opacity-0 group-hover:opacity-100 transition-opacity" style={{ color: accentColor }} />
                                        {s.label}
                                    </a>
                                </li>
                            ))}
                        </ul>
                    </div>

                    {/* Company col */}
                    <div className="lg:col-span-3">
                        <h3 className="font-bold text-white text-base mb-5 flex items-center gap-2">
                            <span className="w-4 h-0.5 inline-block rounded" style={{ backgroundColor: accentColor }}></span>
                            {ui.company || 'Perusahaan'}
                        </h3>
                        <ul className="space-y-2.5">
                            {(t.companyLinks || []).map((link: any) => (
                                <li key={link.page}>
                                    <a
                                        href={getPagePath(link.page)}
                                        onClick={(e) => { e.preventDefault(); onNavigate(link.page); }}
                                        className="flex items-center gap-2 text-sm hover:text-white transition-colors group"
                                    >
                                        <FontAwesomeIcon icon={faChevronRight} className="w-2.5 h-2.5 opacity-0 group-hover:opacity-100 transition-opacity" style={{ color: accentColor }} />
                                        {link.label}
                                    </a>
                                </li>
                            ))}
                        </ul>

                        {/* CTA kecil */}
                        <div className="mt-8">
                            <a
                                border-top-color="transparent"
                                href={getPagePath(Page.Contact)}
                                onClick={(e) => { e.preventDefault(); onNavigate(Page.Contact); }}
                                className="px-5 py-2.5 text-sm font-bold rounded-lg text-white transition-all hover:scale-105 inline-block"
                                style={{ backgroundColor: accentColor }}
                            >
                                {ui.contactConsultant || 'Hubungi Konsultan'}
                            </a>
                        </div>
                    </div>
                </div>

                {/* Bottom bar */}
                <div
                    className="mt-12 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs"
                    style={{ borderTopColor: 'rgba(255,255,255,0.08)', borderTopWidth: 1, borderTopStyle: 'solid' }}
                >
                    <p>&copy; {year} {ui.allRightsReserved || profile.name || ''}. All rights reserved.</p>
                    <p className="opacity-50">Designed with ❤️</p>
                </div>
            </div>
        </footer>
    );
};

export default Footer;
