import React, { useState } from 'react';
import { PortfolioProject } from '../types';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faXmark } from '@fortawesome/free-solid-svg-icons';

interface ProductsProps {
    t: any;
}

const Products: React.FC<ProductsProps> = ({ t }) => {
    const [selectedProduct, setSelectedProduct] = useState<PortfolioProject | null>(null);

    const products = t.productsData || [];

    return (
        <div className="py-16 bg-white animate-fade-in">
            <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                <div className="text-center">
                    <h1 className="text-4xl font-extrabold text-menara-dark-800">{t.products?.title || 'Produk Kami'}</h1>
                    <p className="mt-4 max-w-2xl mx-auto text-xl text-gray-500">{t.products?.subtitle || 'Jelajahi produk-produk berkualitas tinggi kami.'}</p>
                </div>
                
                {products.length === 0 ? (
                    <div className="text-center py-20">
                        <p className="text-gray-400">Belum ada produk yang ditambahkan.</p>
                    </div>
                ) : (
                    <div className="mt-12 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        {products.map((item: PortfolioProject) => {
                            const waPhone  = (t.salesContacts?.[0]?.phone || '').replace(/\D/g,'');
                            const waNumber = waPhone.startsWith('0') ? `62${waPhone.slice(1)}` : waPhone;
                            const waMsg    = encodeURIComponent(`Halo, saya tertarik dengan produk "${item.clientName?.replace(/^Klien:\s*/i, '') || item.alt}". Bisa info lebih lanjut?`);
                            const waUrl    = `https://wa.me/${waNumber}?text=${waMsg}`;

                            return (
                                <div
                                    key={item.id}
                                    className="bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300 flex flex-col border border-gray-100"
                                >
                                    <div 
                                        className="relative aspect-square overflow-hidden bg-gray-100 cursor-pointer group"
                                        onClick={() => setSelectedProduct(item)}
                                    >
                                        <img 
                                            src={item.coverImage} 
                                            alt={item.alt} 
                                            className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" 
                                        />
                                        <div className="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                                            <span className="text-white font-bold text-sm">Lihat Detail Galeri</span>
                                        </div>
                                    </div>
                                    <div className="p-5 flex flex-col flex-grow text-left">
                                        <h3 className="font-extrabold text-gray-900 text-base md:text-lg leading-tight mb-2">
                                            {item.clientName?.replace(/^Klien:\s*/i, '') || item.alt}
                                        </h3>
                                        <p className="text-gray-500 text-sm leading-relaxed flex-grow line-clamp-3">
                                            {item.alt}
                                        </p>
                                        
                                        <a
                                            href={waUrl}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="mt-4 flex items-center justify-center gap-2 w-full py-2.5 bg-menara-red-600 hover:bg-menara-red-500 text-white font-bold rounded-xl transition-all duration-200 hover:scale-[1.02] shadow-sm text-sm"
                                        >
                                            <svg viewBox="0 0 24 24" fill="currentColor" className="w-4 h-4 flex-shrink-0">
                                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                                <path d="M12 0C5.373 0 0 5.373 0 12c0 2.124.557 4.117 1.528 5.845L.057 23.486a.5.5 0 0 0 .609.61l5.757-1.505A11.943 11.943 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.808 9.808 0 0 1-5.022-1.378l-.36-.214-3.733.976.998-3.64-.235-.374A9.775 9.775 0 0 1 2.182 12C2.182 6.57 6.57 2.182 12 2.182S21.818 6.57 21.818 12 17.43 21.818 12 21.818z"/>
                                            </svg>
                                            {t.home?.chatProductBtn || 'Tanya Produk'}
                                        </a>
                                    </div>
                                </div>
                            );
                        })}
                    </div>
                )}
            </div>

            {selectedProduct && (
                <div className="fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4" onClick={() => setSelectedProduct(null)}>
                    <div className="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col" onClick={(e) => e.stopPropagation()}>
                        <div className="p-4 flex justify-between items-center border-b flex-shrink-0">
                            <h2 className="text-xl font-bold text-menara-dark-800">{selectedProduct.clientName?.replace(/^Klien:\s*/i, '') || selectedProduct.alt}</h2>
                            <button onClick={() => setSelectedProduct(null)} className="text-gray-500 hover:text-gray-800">
                                <FontAwesomeIcon icon={faXmark} className="w-7 h-7" />
                            </button>
                        </div>
                        <div className="overflow-y-auto p-4 md:p-6">
                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                {selectedProduct.gallery.map((src, i) => (
                                    <div key={i} className="overflow-hidden rounded-lg aspect-video">
                                        <img src={src} alt={`${selectedProduct.alt} ${i + 1}`} className="w-full h-full object-cover" />
                                    </div>
                                ))}
                                {selectedProduct.gallery.length === 0 && (
                                    <p className="col-span-2 text-center text-gray-400 py-8">{t.ui?.galleryComingSoon || 'Galeri untuk produk ini akan segera hadir.'}</p>
                                )}
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default Products;
