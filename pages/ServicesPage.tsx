import React from 'react';
import { Page } from '../types';

interface ServicesPageProps {
    onNavigate: (page: Page, slug?: string) => void;
    t: any;
}

const ServicesPage: React.FC<ServicesPageProps> = ({ onNavigate, t }) => {
    return (
        <div className="py-16 bg-white overflow-hidden">
            <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                <div className="text-center opacity-0 animate-fade-in-up">
                    <h1 className="text-4xl font-extrabold text-menara-dark-800">{t.servicesPage?.title}</h1>
                    <p className="mt-4 max-w-3xl mx-auto text-xl text-gray-500">
                        {t.servicesPage?.subtitle}
                    </p>
                </div>

                <div className="mt-16 grid grid-cols-2 lg:grid-cols-3 gap-4 md:gap-8">
                    {(t.servicesMenuData || []).map((service: any, index: number) => (
                        <div
                            key={service.slug || index}
                            className="flex flex-col bg-white border border-menara-light-300 rounded-2xl shadow-sm hover:shadow-xl hover:-translate-y-1 transform transition-all duration-300 p-6 opacity-0 animate-fade-in-up"
                            style={{ animationDelay: `${index * 0.1}s` }}
                        >
                            <div className="flex-shrink-0 h-14 w-14 flex items-center justify-center bg-menara-red-100 text-menara-red-700 rounded-xl">
                                {service.icon}
                            </div>
                            <div className="mt-5 flex-grow">
                                <h3 className="text-lg font-bold text-menara-dark-800">{service.label}</h3>
                                <p className="mt-2 text-sm text-menara-dark-600">{service.description}</p>
                            </div>
                            <div className="mt-5">
                                <button
                                    onClick={() => onNavigate(Page.ServiceDetail, service.slug)}
                                    className="font-bold text-menara-red-700 hover:text-menara-red-800 transition-colors group"
                                >
                                    {t.ui?.viewDetails || 'Lihat Detail'} <span className="inline-block transition-transform group-hover:translate-x-1">&rarr;</span>
                                </button>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </div>
    );
};

export default ServicesPage;
