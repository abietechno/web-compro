import React from 'react';
import { Page } from '../types';

// Import icons
import HomeIcon from './icons/HomeIcon';
import Squares2X2Icon from './icons/Squares2X2Icon';
import RectangleStackIcon from './icons/RectangleStackIcon';
import NewspaperIcon from './icons/NewspaperIcon';
import ChatBubbleOvalLeftEllipsisIcon from './icons/ChatBubbleOvalLeftEllipsisIcon';

interface BottomNavProps {
    currentPage: Page;
    onNavigate: (page: Page, slug?: string) => void;
    t: any;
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

function getPagePath(page: Page): string {
    return PAGE_PATHS[page] || '/';
}

const BottomNav: React.FC<BottomNavProps> = ({ currentPage, onNavigate, t }) => {
    const navItems = t.bottomNavItems;
    const isServicePage = currentPage === Page.ServiceDetail;

    return (
        <nav className="lg:hidden fixed bottom-4 left-1/2 -translate-x-1/2 w-[95%] max-w-md h-16 bg-gray-200/40 backdrop-blur-xl rounded-full shadow-lg z-40 border border-white/30">
            <div className="flex justify-around items-center h-full">
                {(navItems || []).map((item: any) => {
                    const isActive = currentPage === item.page || (item.page === Page.Services && isServicePage);
                    const itemClass = isActive ? 'text-menara-dark-900' : 'text-menara-dark-600 hover:text-menara-dark-900';
                    return (
                        <a
                            key={item.label}
                            href={getPagePath(item.page)}
                            onClick={(e) => { e.preventDefault(); onNavigate(item.page); }}
                            className={`flex flex-col items-center justify-center space-y-1 transition-colors duration-200 ${itemClass}`}
                        >
                            <div className="w-6 h-6">{item.icon}</div>
                            <span className="text-xs font-bold">{item.label}</span>
                        </a>
                    );
                })}
            </div>
        </nav>
    );
};

export default BottomNav;