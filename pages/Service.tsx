

import React from 'react';
// FIX: Update import to use `translations` object and adapt component to data structure.
import { translations } from '../konten';
import CheckIcon from '../components/icons/CheckIcon';

const Service: React.FC<{ t?: any }> = ({ t }) => {
    const services = translations.id.servicesMenuData;
    const whyChooseUs = translations.id.whyChooseUs;
    const companyName = t?.companyProfile?.name || '';

    return (
        <div className="py-16 bg-white overflow-hidden">
            <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                <div className="text-center opacity-0 animate-fade-in-up">
                    <h1 className="text-4xl font-extrabold text-menara-dark-800">Produk & Layanan Kami</h1>
                    <p className="mt-4 max-w-2xl mx-auto text-xl text-menara-dark-600">
                        Kami menyediakan berbagai layanan dan solusi untuk segala kebutuhan proyek Anda.
                    </p>
                </div>

                <div className="mt-16 space-y-12 opacity-0 animate-fade-in-up" style={{ animationDelay: '0.2s' }}>
                    {services.map((service, index) => {
                        return (
                            <div key={index} className="flex flex-col md:flex-row items-center gap-8 p-8 border border-menara-light-300 rounded-lg shadow-sm">
                                <div className="flex-shrink-0">
                                    <div className="flex items-center justify-center h-20 w-20 rounded-full bg-menara-gold-100 text-menara-gold-600">
                                        {/* FIX: Render icon component directly from data */}
                                        {service.icon}
                                    </div>
                                </div>
                                <div>
                                    {/* FIX: Use `label` property instead of `title` */}
                                    <h2 className="text-2xl font-bold text-menara-dark-800">{service.label}</h2>
                                    <p className="mt-2 text-menara-dark-600">{service.description}</p>
                                </div>
                            </div>
                        )
                    })}
                </div>

                <div className="mt-20 py-16 bg-menara-light-200 rounded-lg opacity-0 animate-fade-in-up" style={{ animationDelay: '0.4s' }}>
                    <h2 className="text-3xl font-bold text-center mb-10 text-menara-dark-900">Keunggulan {companyName}</h2>
                    <div className="max-w-4xl mx-auto grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6">
                        {whyChooseUs.map((reason, index) => (
                            <div key={index} className="flex items-center">
                                <CheckIcon />
                                <span className="ml-3 text-lg text-menara-dark-700">{reason}</span>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </div>
    );
};

export default Service;