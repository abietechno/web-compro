import React, { useState } from 'react';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faCheck, faTimes, faChevronLeft, faChevronRight, faExpand } from '@fortawesome/free-solid-svg-icons';

interface ServiceDetailProps {
    slug: string;
    t: any;
}

// ─── Lightbox component ───────────────────────────────────────────────────────
const Lightbox: React.FC<{
    images: string[];
    index: number;
    onClose: () => void;
}> = ({ images, index, onClose }) => {
    const [current, setCurrent] = useState(index);

    const prev = (e: React.MouseEvent) => {
        e.stopPropagation();
        setCurrent(i => (i - 1 + images.length) % images.length);
    };
    const next = (e: React.MouseEvent) => {
        e.stopPropagation();
        setCurrent(i => (i + 1) % images.length);
    };

    React.useEffect(() => {
        const onKey = (e: KeyboardEvent) => {
            if (e.key === 'Escape') onClose();
            if (e.key === 'ArrowLeft') setCurrent(i => (i - 1 + images.length) % images.length);
            if (e.key === 'ArrowRight') setCurrent(i => (i + 1) % images.length);
        };
        window.addEventListener('keydown', onKey);
        return () => window.removeEventListener('keydown', onKey);
    }, [images.length, onClose]);

    return (
        <div
            className="fixed inset-0 z-[999] bg-black/95 flex items-center justify-center"
            onClick={onClose}
        >
            {/* Close button */}
            <button
                onClick={onClose}
                className="absolute top-4 right-4 text-white/70 hover:text-white w-10 h-10 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 transition z-10"
            >
                <FontAwesomeIcon icon={faTimes} />
            </button>

            {/* Counter */}
            <div className="absolute top-4 left-1/2 -translate-x-1/2 text-white/60 text-sm font-medium">
                {current + 1} / {images.length}
            </div>

            {/* Prev */}
            {images.length > 1 && (
                <button
                    onClick={prev}
                    className="absolute left-4 top-1/2 -translate-y-1/2 text-white/70 hover:text-white w-10 h-10 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 transition z-10"
                >
                    <FontAwesomeIcon icon={faChevronLeft} />
                </button>
            )}

            {/* Image */}
            <div className="max-w-5xl max-h-[85vh] w-full mx-16" onClick={e => e.stopPropagation()}>
                <img
                    src={images[current]}
                    alt={`Gallery ${current + 1}`}
                    className="w-full h-full object-contain rounded-lg shadow-2xl"
                    style={{ maxHeight: '85vh' }}
                />
            </div>

            {/* Next */}
            {images.length > 1 && (
                <button
                    onClick={next}
                    className="absolute right-4 top-1/2 -translate-y-1/2 text-white/70 hover:text-white w-10 h-10 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 transition z-10"
                >
                    <FontAwesomeIcon icon={faChevronRight} />
                </button>
            )}

            {/* Thumbnail strip */}
            {images.length > 1 && (
                <div className="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 px-4 overflow-x-auto max-w-full">
                    {images.map((url, i) => (
                        <button
                            key={i}
                            onClick={e => { e.stopPropagation(); setCurrent(i); }}
                            className={`flex-shrink-0 w-14 h-10 rounded overflow-hidden border-2 transition ${
                                i === current ? 'border-white opacity-100' : 'border-transparent opacity-50 hover:opacity-75'
                            }`}
                        >
                            <img src={url} alt="" className="w-full h-full object-cover" />
                        </button>
                    ))}
                </div>
            )}
        </div>
    );
};

// ─── Feature Cards Section ────────────────────────────────────────────────────
const FeatureCards: React.FC<{ cards: any[] }> = ({ cards }) => {
    if (!cards || cards.length === 0) return null;
    return (
        <section className="py-16 bg-gray-50">
            <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                <div className={`grid gap-6 ${
                    cards.length === 1 ? 'grid-cols-1 max-w-sm mx-auto' :
                    cards.length === 2 ? 'grid-cols-1 sm:grid-cols-2 max-w-2xl mx-auto' :
                    cards.length === 4 ? 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4' :
                    'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3'
                }`}>
                    {cards.map((card: any, i: number) => (
                        <div
                            key={i}
                            className="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md hover:-translate-y-1 transition-all duration-300 group"
                        >
                            {card.icon && (
                                <div className="text-4xl mb-4 w-14 h-14 bg-menara-red-50 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                    {card.icon}
                                </div>
                            )}
                            {card.title && (
                                <h3 className="text-lg font-bold text-menara-dark-900 mb-2 leading-snug">{card.title}</h3>
                            )}
                            {card.desc && (
                                <p className="text-gray-500 text-sm leading-relaxed">{card.desc}</p>
                            )}
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
};

// ─── Gallery Section ──────────────────────────────────────────────────────────
const GallerySection: React.FC<{
    images: string[];
    title: string;
    t: any;
}> = ({ images, title, t }) => {
    const [lightboxIndex, setLightboxIndex] = useState<number | null>(null);

    if (!images || images.length === 0) return null;

    // Masonry-style layout: first image is wide (col-span-2), rest are normal
    return (
        <>
            <section className="py-20 bg-white">
                <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 className="text-3xl font-extrabold text-menara-dark-900 mb-2">
                        {t.serviceDetail?.galleryTitle || 'Galeri Foto'}
                    </h2>
                    <p className="text-gray-500 mb-8">
                        {t.serviceDetail?.gallerySubtitle || 'Dokumentasi dan hasil pekerjaan kami.'}
                    </p>

                    {images.length === 1 ? (
                        // Single image — full width
                        <div
                            className="relative rounded-2xl overflow-hidden cursor-zoom-in shadow-lg group"
                            style={{ aspectRatio: '16/7' }}
                            onClick={() => setLightboxIndex(0)}
                        >
                            <img src={images[0]} alt={title} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                            <div className="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition flex items-center justify-center">
                                <div className="opacity-0 group-hover:opacity-100 transition w-12 h-12 bg-white/80 backdrop-blur rounded-full flex items-center justify-center text-gray-800">
                                    <FontAwesomeIcon icon={faExpand} />
                                </div>
                            </div>
                        </div>
                    ) : (
                        // Masonry grid
                        <div className="grid grid-cols-2 lg:grid-cols-3 gap-4">
                            {images.map((url, i) => {
                                const isFirst = i === 0;
                                return (
                                    <div
                                        key={i}
                                        className={`relative rounded-2xl overflow-hidden cursor-zoom-in shadow-md group ${
                                            isFirst ? 'col-span-2 lg:col-span-2' : ''
                                        }`}
                                        style={{ aspectRatio: isFirst ? '16/7' : '4/3' }}
                                        onClick={() => setLightboxIndex(i)}
                                    >
                                        <img
                                            src={url}
                                            alt={`${title} ${i + 1}`}
                                            className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                        />
                                        <div className="absolute inset-0 bg-black/0 group-hover:bg-black/25 transition flex items-center justify-center">
                                            <div className="opacity-0 group-hover:opacity-100 transition w-10 h-10 bg-white/80 backdrop-blur rounded-full flex items-center justify-center text-gray-700 text-sm">
                                                <FontAwesomeIcon icon={faExpand} />
                                            </div>
                                        </div>
                                    </div>
                                );
                            })}
                        </div>
                    )}

                    {/* Photo count badge */}
                    <p className="text-center text-sm text-gray-400 mt-4">
                        {images.length} foto · Klik untuk memperbesar
                    </p>
                </div>
            </section>

            {/* Lightbox */}
            {lightboxIndex !== null && (
                <Lightbox
                    images={images}
                    index={lightboxIndex}
                    onClose={() => setLightboxIndex(null)}
                />
            )}
        </>
    );
};

// ─── Main ServiceDetail Component ─────────────────────────────────────────────
const ServiceDetail: React.FC<ServiceDetailProps> = ({ slug, t }) => {
    const detail   = t.serviceDetails?.[slug];
    const menuItem = (t.servicesMenuData || []).find((s: any) => s.slug === slug);

    if (!detail && !menuItem) {
        return (
            <div className="min-h-[60vh] flex items-center justify-center bg-white">
                <div className="text-center">
                    <p className="text-5xl mb-4">🔍</p>
                    <h1 className="text-2xl font-bold text-gray-700">Layanan tidak ditemukan</h1>
                    <p className="text-gray-500 mt-2">
                        Slug: <code className="bg-gray-100 px-2 py-0.5 rounded text-sm">{slug}</code>
                    </p>
                </div>
            </div>
        );
    }

    const title       = detail?.title       || menuItem?.label       || slug;
    const description = detail?.description || menuItem?.description || '';
    const imageUrl    = detail?.imageUrl    || menuItem?.imageUrl    || '';
    const features    = detail?.features    || [];
    const portfolio   = detail?.portfolio   || [];
    const gallery     = detail?.gallery     || [];
    const featCards   = detail?.featCards   || [];

    const hasContent = features.length > 0 || portfolio.length > 0 || gallery.length > 0 || featCards.length > 0;

    return (
        <div className="bg-white animate-fade-in">

            {/* ── Hero ── */}
            <section className="relative py-24 lg:py-36 text-white overflow-hidden">
                <div className="absolute inset-0">
                    {imageUrl && (
                        <img
                            src={imageUrl}
                            alt={title}
                            className="w-full h-full object-cover"
                        />
                    )}
                    <div className="absolute inset-0 bg-gradient-to-t from-menara-dark-900 via-menara-dark-900/60 to-menara-dark-900/20"></div>
                </div>
                <div className="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
                    <h1 className="text-4xl lg:text-5xl font-extrabold">{title}</h1>
                    <p className="mt-4 text-xl text-white/80 max-w-3xl mx-auto leading-relaxed">{description}</p>
                </div>
            </section>

            {/* ── Feature Cards (between hero and checklist) ── */}
            {featCards.length > 0 && <FeatureCards cards={featCards} />}

            {/* ── Content: Features checklist + Portfolio ── */}
            {(features.length > 0 || portfolio.length > 0) && (
                <section className="py-20">
                    <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="grid lg:grid-cols-2 gap-16 items-start">

                            {/* Features checklist */}
                            {features.length > 0 && (
                                <div>
                                    <h2 className="text-3xl font-extrabold text-menara-dark-900 mb-3">
                                        {t.serviceDetail?.whatWeOffer || 'Apa yang Kami Tawarkan'}
                                    </h2>
                                    <p className="text-gray-500 mb-8 leading-relaxed">
                                        {t.serviceDetail?.whatWeOfferSubtitle || ''}
                                    </p>
                                    <ul className="space-y-4">
                                        {features.map((feature: string, i: number) => (
                                            <li key={i} className="flex items-start gap-3">
                                                <div className="flex-shrink-0 mt-0.5 w-5 h-5 bg-menara-red-100 text-menara-red-600 rounded-full flex items-center justify-center">
                                                    <FontAwesomeIcon icon={faCheck} className="w-3 h-3" />
                                                </div>
                                                <span className="text-menara-dark-700">{feature}</span>
                                            </li>
                                        ))}
                                    </ul>
                                </div>
                            )}

                            {/* Portfolio grid (legacy) */}
                            {portfolio.length > 0 && (
                                <div className="grid grid-cols-2 gap-4">
                                    {portfolio.map((item: any, index: number) => (
                                        <div
                                            key={item.id || index}
                                            className={`rounded-xl overflow-hidden shadow-lg ${index === 0 ? 'col-span-2' : ''}`}
                                            style={{ aspectRatio: index === 0 ? '16/7' : '4/3' }}
                                        >
                                            <img
                                                src={item.coverImage}
                                                alt={item.alt || title}
                                                className="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                                            />
                                        </div>
                                    ))}
                                </div>
                            )}
                        </div>
                    </div>
                </section>
            )}

            {/* ── Gallery ── */}
            {gallery.length > 0 && (
                <GallerySection images={gallery} title={title} t={t} />
            )}

            {/* ── Empty state ── */}
            {!hasContent && (
                <section className="py-20">
                    <div className="container mx-auto px-4">
                        <div className="text-center py-16 text-gray-400">
                            <p className="text-4xl mb-3">🚧</p>
                            <p className="text-lg">Detail layanan ini sedang disiapkan.</p>
                            <p className="text-sm mt-2">Hubungi kami untuk informasi lebih lanjut.</p>
                        </div>
                    </div>
                </section>
            )}
        </div>
    );
};

export default ServiceDetail;
