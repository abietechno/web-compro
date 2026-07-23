import React, { useState, useEffect, useCallback, useRef } from 'react';
import { Page, PortfolioProject } from '../types';
import { Language } from '../App';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faChevronLeft, faChevronRight, faPlay, faXmark, faQuoteLeft, faStar } from '@fortawesome/free-solid-svg-icons';

interface HomeProps {
    onNavigate: (page: Page, slug?: string) => void;
    t: any;
    language: Language;
}

const Home: React.FC<HomeProps> = ({ onNavigate, t, language }) => {
    const [currentTestimonial, setCurrentTestimonial] = useState(0);
    const [selectedProject, setSelectedProject]       = useState<PortfolioProject | null>(null);
    const [carouselIndex, setCarouselIndex]           = useState(0);
    const [isDragging, setIsDragging]                 = useState(false);
    const [dragStart, setDragStart]                   = useState(0);
    const [windowWidth, setWindowWidth]               = useState(window.innerWidth);
    const carouselRef                                 = useRef<HTMLDivElement>(null);

    const testimonials = t.testimonials  || [];
    const portfolio    = t.productsData || [];
    const services     = t.servicesMenuData || [];

    // Responsive items per view: 1 on mobile, 2 on tablet, 3 on desktop
    const itemsPerView = windowWidth < 640 ? 1 : windowWidth < 1024 ? 2 : 3;
    const maxIndex     = Math.max(0, portfolio.length - itemsPerView);

    // Track window resize
    useEffect(() => {
        const onResize = () => setWindowWidth(window.innerWidth);
        window.addEventListener('resize', onResize);
        return () => window.removeEventListener('resize', onResize);
    }, []);

    // Reset carousel index when itemsPerView changes
    useEffect(() => {
        setCarouselIndex(0);
    }, [itemsPerView]);

    // Auto-advance testimonial
    const nextTestimonial = useCallback(() => {
        setCurrentTestimonial(prev => (prev + 1) % Math.max(1, testimonials.length));
    }, [testimonials.length]);

    useEffect(() => {
        const t = setInterval(nextTestimonial, 5000);
        return () => clearInterval(t);
    }, [nextTestimonial]);

    // Auto-advance carousel
    useEffect(() => {
        const t = setInterval(() => {
            setCarouselIndex(prev => prev >= maxIndex ? 0 : prev + 1);
        }, 3500);
        return () => clearInterval(t);
    }, [maxIndex]);

    // Drag/swipe support for carousel
    const onDragStart = (x: number) => { setIsDragging(true); setDragStart(x); };
    const onDragEnd   = (x: number) => {
        if (!isDragging) return;
        setIsDragging(false);
        const diff = dragStart - x;
        if (Math.abs(diff) > 50) {
            if (diff > 0) setCarouselIndex(p => Math.min(p + 1, maxIndex));
            else          setCarouselIndex(p => Math.max(p - 1, 0));
        }
    };

    const getOffset = () => {
        const el = carouselRef.current?.children[0] as HTMLElement;
        if (!el) return `translateX(-${carouselIndex * (100 / itemsPerView)}%)`;
        return `translateX(-${carouselIndex * (100 / itemsPerView)}%)`;
    };

    return (
        <div className="animate-fade-in">

            {/* ── HERO ──────────────────────────────────────────────── */}
            <section className="relative text-white min-h-[90vh] flex items-end pb-20 pt-40 lg:items-center overflow-hidden">
                <div className="absolute inset-0">
                    <img
                        src={t.companyProfile?.heroImageUrl || '/images/slider/mns.png'}
                        alt="Hero Background"
                        className="w-full h-full object-cover"
                        onError={(e) => { (e.target as HTMLImageElement).style.display = 'none'; }}
                    />
                    <div className="absolute inset-0 bg-gradient-to-r from-black/80 via-black/50 to-transparent"></div>
                </div>
                <div className="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div className="max-w-2xl">
                        <h1
                            className="text-4xl sm:text-5xl lg:text-6xl font-extrabold font-heading tracking-tight text-white leading-tight"
                            dangerouslySetInnerHTML={{ __html: t.home?.heroTitle || '' }}
                        />
                        <p className="mt-6 text-lg sm:text-xl text-white/80 leading-relaxed">
                            {t.home?.heroSubtitle}
                        </p>
                        <div className="mt-10 flex flex-wrap gap-4">
                            <button
                                onClick={() => onNavigate(Page.Services)}
                                className="px-8 py-4 bg-menara-red-600 text-white font-bold rounded-lg hover:bg-menara-red-500 transition-all duration-300 shadow-lg hover:shadow-menara-red-500/30 hover:scale-105"
                            >
                                {t.home?.exploreServicesBtn}
                            </button>
                            <button
                                onClick={() => onNavigate(Page.Projects)}
                                className="px-8 py-4 bg-white/10 backdrop-blur-sm border border-white/30 text-white font-bold rounded-lg hover:bg-white/20 transition-all duration-300 hover:scale-105"
                            >
                                {t.home?.viewPortfolioBtn}
                            </button>
                        </div>
                        {/* Stats */}
                        <div className="mt-14 flex gap-8">
                            {[['150+','Proyek Selesai'],['8+','Tahun Pengalaman'],['100%','Kepuasan Klien']].map(([num, label]) => (
                                <div key={label}>
                                    <p className="text-3xl font-extrabold text-white">{num}</p>
                                    <p className="text-white/60 text-sm mt-0.5">{label}</p>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </section>

            {/* ── PORTFOLIO CAROUSEL ────────────────────────────────── */}
            <section className="py-20 bg-white overflow-hidden">
                <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="flex items-end justify-between mb-12">
                        <div>
                            <p className="text-menara-red-600 font-bold text-sm tracking-widest uppercase mb-2">Portfolio</p>
                            <h2 className="text-3xl lg:text-4xl font-extrabold text-menara-dark-900">
                                {t.home?.latestPortfolioTitle || 'Portfolio Terbaru'}
                            </h2>
                            <p className="mt-3 max-w-xl text-gray-500">
                                {t.home?.latestPortfolioSubtitle}
                            </p>
                        </div>
                        <div className="hidden md:flex gap-2">
                            <button
                                onClick={() => setCarouselIndex(p => Math.max(p - 1, 0))}
                                disabled={carouselIndex === 0}
                                className="w-10 h-10 rounded-full border-2 border-gray-200 flex items-center justify-center text-gray-600 hover:border-menara-dark-800 hover:text-menara-dark-800 disabled:opacity-30 transition-colors"
                            >
                                <FontAwesomeIcon icon={faChevronLeft} className="w-4 h-4" />
                            </button>
                            <button
                                onClick={() => setCarouselIndex(p => Math.min(p + 1, maxIndex))}
                                disabled={carouselIndex >= maxIndex}
                                className="w-10 h-10 rounded-full border-2 border-gray-200 flex items-center justify-center text-gray-600 hover:border-menara-dark-800 hover:text-menara-dark-800 disabled:opacity-30 transition-colors"
                            >
                                <FontAwesomeIcon icon={faChevronRight} className="w-4 h-4" />
                            </button>
                        </div>
                    </div>

                    {/* Carousel track — product card style */}
                    <div
                        className="overflow-hidden cursor-grab active:cursor-grabbing select-none"
                        onMouseDown={(e) => onDragStart(e.clientX)}
                        onMouseUp={(e) => onDragEnd(e.clientX)}
                        onMouseLeave={() => setIsDragging(false)}
                        onTouchStart={(e) => onDragStart(e.touches[0].clientX)}
                        onTouchEnd={(e) => onDragEnd(e.changedTouches[0].clientX)}
                    >
                        <div
                            ref={carouselRef}
                            className="flex transition-transform duration-500 ease-out"
                            style={{ transform: getOffset() }}
                        >
                            {portfolio.map((item: PortfolioProject) => {
                                const waPhone  = (t.salesContacts?.[0]?.phone || '').replace(/\D/g,'');
                                const waNumber = waPhone.startsWith('0') ? `62${waPhone.slice(1)}` : waPhone;
                                const waMsg    = encodeURIComponent(`Halo, saya tertarik dengan produk "${item.alt}". Bisa info lebih lanjut?`);
                                const waUrl    = `https://wa.me/${waNumber}?text=${waMsg}`;

                                return (
                                    <div
                                        key={item.id}
                                        className="flex-shrink-0 px-3"
                                        style={{ width: `${100 / itemsPerView}%` }}
                                    >
                                        <div className="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow duration-300 flex flex-col">
                                            {/* Foto produk */}
                                            <div
                                                className="relative overflow-hidden cursor-pointer"
                                                style={{ aspectRatio: '4/3' }}
                                                onClick={() => setSelectedProject(item)}
                                            >
                                                <img
                                                    src={item.coverImage}
                                                    alt={item.alt}
                                                    className="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                                                    draggable={false}
                                                />
                                                {item.type === 'video' && (
                                                    <div className="absolute inset-0 flex items-center justify-center bg-black/20">
                                                        <div className="w-12 h-12 bg-white/80 rounded-full flex items-center justify-center shadow-lg">
                                                            <FontAwesomeIcon icon={faPlay} className="text-menara-red-600 w-5 h-5 ml-0.5" />
                                                        </div>
                                                    </div>
                                                )}
                                            </div>

                                            {/* Konten card */}
                                            <div className="p-5 flex flex-col flex-grow">
                                                <h3 className="font-extrabold text-gray-900 text-base md:text-lg leading-tight mb-2">
                                                    {item.clientName?.replace(/^Klien:\s*/i, '') || item.alt}
                                                </h3>
                                                <p className="text-gray-500 text-sm leading-relaxed flex-grow line-clamp-3">
                                                    {item.alt}
                                                </p>

                                                {/* Tombol Tanya Produk */}
                                                <a
                                                    href={waUrl}
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    className="mt-4 flex items-center justify-center gap-2 w-full py-3 bg-menara-red-600 hover:bg-menara-red-500 text-white font-bold rounded-xl transition-all duration-200 hover:scale-[1.02] shadow-sm"
                                                    onClick={(e) => e.stopPropagation()}
                                                >
                                                    {/* WA icon */}
                                                    <svg viewBox="0 0 24 24" fill="currentColor" className="w-5 h-5 flex-shrink-0">
                                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                                        <path d="M12 0C5.373 0 0 5.373 0 12c0 2.124.557 4.117 1.528 5.845L.057 23.486a.5.5 0 0 0 .609.61l5.757-1.505A11.943 11.943 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.808 9.808 0 0 1-5.022-1.378l-.36-.214-3.733.976.998-3.64-.235-.374A9.775 9.775 0 0 1 2.182 12C2.182 6.57 6.57 2.182 12 2.182S21.818 6.57 21.818 12 17.43 21.818 12 21.818z"/>
                                                    </svg>
                                                    {t.home?.chatProductBtn || 'Tanya Produk'}
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                );
                            })}
                        </div>
                    </div>

                    {/* Dots */}
                    <div className="flex justify-center gap-2 mt-6">
                        {Array.from({ length: maxIndex + 1 }).map((_, i) => (
                            <button
                                key={i}
                                onClick={() => setCarouselIndex(i)}
                                className={`transition-all duration-300 rounded-full ${
                                    i === carouselIndex ? 'w-8 h-2 bg-menara-dark-800' : 'w-2 h-2 bg-gray-300 hover:bg-gray-400'
                                }`}
                            />
                        ))}
                    </div>

                    <div className="text-center mt-10">
                        <button
                            onClick={() => onNavigate(Page.Products)}
                            className="inline-flex items-center gap-2 px-8 py-3 bg-menara-dark-800 text-white font-bold rounded-lg hover:bg-menara-dark-700 transition-all hover:scale-105"
                        >
                            {t.home?.viewAllProjectsBtn}
                            <FontAwesomeIcon icon={faChevronRight} className="w-4 h-4" />
                        </button>
                    </div>
                </div>
            </section>

            {/* ── SERVICES ──────────────────────────────────────────── */}
            <section className="py-20 bg-menara-light-200">
                <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="text-center mb-12">
                        <p className="text-menara-red-600 font-bold text-sm tracking-widest uppercase mb-2">Layanan</p>
                        <h2 className="text-3xl lg:text-4xl font-extrabold text-menara-dark-900">{t.home?.featuredServicesTitle}</h2>
                        <p className="mt-3 max-w-2xl mx-auto text-gray-500">{t.home?.featuredServicesSubtitle}</p>
                    </div>
                    <div className="grid grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                        {services.slice(0, 6).map((service: any, index: number) => (
                            <div
                                key={index}
                                onClick={() => onNavigate(Page.ServiceDetail, service.slug)}
                                className="group relative overflow-hidden rounded-2xl bg-white shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 text-left cursor-pointer"
                            >
                                {/* Color accent bar */}
                                <div className="absolute top-0 left-0 right-0 h-1 bg-menara-red-600 scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
                                <div className="p-5 md:p-6">
                                    <div className="h-12 w-12 flex items-center justify-center bg-menara-red-50 text-menara-red-600 rounded-xl mb-4 group-hover:bg-menara-red-600 group-hover:text-white transition-colors duration-300">
                                        {service.icon}
                                    </div>
                                    <h3 className="font-bold text-menara-dark-800 text-sm md:text-base">{service.label}</h3>
                                    <p className="mt-1.5 text-xs md:text-sm text-gray-500 hidden sm:block line-clamp-2">{service.description}</p>
                                    <div className="mt-5">
                                        <div className="font-bold text-menara-red-600 text-sm flex items-center gap-1 group-hover:gap-2 transition-all">
                                            {t.ui?.learnMore || 'Pelajari Lebih Lanjut'} <FontAwesomeIcon icon={faChevronRight} className="w-3 h-3" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            {/* ── ABOUT ─────────────────────────────────────────────── */}
            <section className="py-20 bg-white">
                <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="grid lg:grid-cols-2 gap-16 items-center">
                        <div>
                            <p className="text-menara-red-600 font-bold text-sm tracking-widest uppercase mb-2">Tentang Kami</p>
                            <h2 className="text-3xl lg:text-4xl font-extrabold text-menara-dark-900 leading-tight">
                                {t.home?.aboutTitle} {t.companyProfile?.name}
                            </h2>
                            <p className="mt-5 text-gray-600 leading-relaxed">{t.companyProfile?.about}</p>
                            <ul className="mt-8 space-y-3">
                                {(t.whyChooseUs || []).slice(0, 4).map((reason: string) => (
                                    <li key={reason} className="flex items-center gap-3">
                                        <div className="w-5 h-5 bg-menara-red-100 text-menara-red-600 rounded-full flex items-center justify-center flex-shrink-0">
                                            <svg className="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fillRule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clipRule="evenodd" />
                                            </svg>
                                        </div>
                                        <span className="text-gray-700">{reason}</span>
                                    </li>
                                ))}
                            </ul>
                            <button
                                onClick={() => onNavigate(Page.Company)}
                                className="mt-8 px-7 py-3 bg-menara-dark-800 text-white font-bold rounded-lg hover:bg-menara-dark-700 transition-all"
                            >
                                {t.home?.moreAboutUsBtn}
                            </button>
                        </div>
                        <div className="relative rounded-2xl overflow-hidden shadow-2xl group aspect-video">
                            <img
                                src="https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1374&q=80"
                                alt={t.home?.teamAlt}
                                className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                            />
                            <div className="absolute inset-0 bg-black/30 flex items-center justify-center">
                                <div className="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-white/30 transition cursor-pointer">
                                    <FontAwesomeIcon icon={faPlay} className="text-white text-2xl ml-1" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* ── TESTIMONIALS (compact card style) ─────────────────── */}
            <section className="py-20 bg-gray-50">
                <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="text-center mb-12">
                        <p className="text-menara-red-600 font-bold text-sm tracking-widest uppercase mb-2">Testimoni</p>
                        <h2 className="text-3xl lg:text-4xl font-extrabold text-menara-dark-900">{t.home?.testimonialsTitle}</h2>
                        <p className="mt-3 text-gray-500">{t.home?.testimonialsSubtitle}</p>
                    </div>

                    <div className="relative max-w-5xl mx-auto">
                        {/* Card grid — show 3 compact cards */}
                        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                            {testimonials.map((testimonial: any, idx: number) => (
                                <div
                                    key={testimonial.author + idx}
                                    className={`bg-white rounded-2xl p-6 shadow-sm border transition-all duration-300 ${
                                        idx === currentTestimonial
                                            ? 'border-menara-red-200 shadow-lg scale-105 ring-2 ring-menara-red-100'
                                            : 'border-gray-100 hover:shadow-md'
                                    }`}
                                >
                                    {/* Stars */}
                                    <div className="flex gap-1 mb-4">
                                        {[...Array(5)].map((_, i) => (
                                            <FontAwesomeIcon key={i} icon={faStar} className="w-3.5 h-3.5 text-yellow-400" />
                                        ))}
                                    </div>
                                    {/* Quote icon */}
                                    <FontAwesomeIcon icon={faQuoteLeft} className="w-6 h-6 text-menara-red-100 mb-3" />
                                    <p className="text-gray-600 text-sm leading-relaxed line-clamp-4">
                                        {testimonial.quote}
                                    </p>
                                    <div className="flex items-center gap-3 mt-5 pt-4 border-t border-gray-50">
                                        <img
                                            src={testimonial.imageUrl}
                                            alt={testimonial.author}
                                            className="w-10 h-10 rounded-full object-cover border-2 border-gray-100 flex-shrink-0"
                                        />
                                        <div>
                                            <p className="font-bold text-menara-dark-800 text-sm">{testimonial.author}</p>
                                            <p className="text-xs text-gray-400">{testimonial.role}</p>
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>

                        {/* Dots */}
                        {testimonials.length > 1 && (
                            <div className="flex justify-center gap-2 mt-8">
                                {testimonials.map((_: any, i: number) => (
                                    <button
                                        key={i}
                                        onClick={() => setCurrentTestimonial(i)}
                                        className={`rounded-full transition-all duration-300 ${
                                            i === currentTestimonial ? 'w-8 h-2 bg-menara-red-600' : 'w-2 h-2 bg-gray-300'
                                        }`}
                                    />
                                ))}
                            </div>
                        )}
                    </div>
                </div>
            </section>

            {/* ── PORTFOLIO MODAL ───────────────────────────────────── */}
            {selectedProject && (
                <div
                    className="fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4"
                    onClick={() => setSelectedProject(null)}
                >
                    <div
                        className="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col"
                        onClick={(e) => e.stopPropagation()}
                    >
                        <div className="sticky top-0 bg-white/90 backdrop-blur-md p-4 flex justify-between items-center border-b flex-shrink-0">
                            <h2 className="text-xl font-bold text-menara-dark-800">{selectedProject.clientName}</h2>
                            <button onClick={() => setSelectedProject(null)} className="text-gray-400 hover:text-gray-700">
                                <FontAwesomeIcon icon={faXmark} className="w-7 h-7" />
                            </button>
                        </div>
                        <div className="overflow-y-auto p-4 md:p-6">
                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                {selectedProject.gallery.map((src, i) => (
                                    <div key={i} className="overflow-hidden rounded-xl aspect-video">
                                        <img src={src} alt={`${selectedProject.alt} ${i + 1}`} className="w-full h-full object-cover" />
                                    </div>
                                ))}
                                {selectedProject.gallery.length === 0 && (
                                    <p className="col-span-2 text-center text-gray-400 py-8">{t.ui?.galleryComingSoon}</p>
                                )}
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default Home;
