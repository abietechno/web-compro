import React from 'react';
import { Page } from '../types';

interface CtaBannerProps {
    onNavigate: (page: Page, slug?: string) => void;
    t: any;
}

const CtaBanner: React.FC<CtaBannerProps> = ({ onNavigate, t }) => {
    return (
        <section className="bg-menara-dark-800">
            <div className="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div className="max-w-4xl mx-auto text-center">
                    <h2 className="text-3xl font-extrabold text-white">{t.cta.title}</h2>
                    <p className="mt-4 text-xl text-menara-light-300">
                        {t.cta.subtitle}
                    </p>
                    <div className="mt-8">
                         <button
                            onClick={() => onNavigate(Page.Contact)}
                            className="px-8 py-4 bg-menara-red-600 text-white font-bold rounded-md hover:bg-menara-red-500 transition duration-300 transform hover:scale-105"
                        >
                            {t.cta.button}
                        </button>
                    </div>
                </div>
            </div>
        </section>
    );
};

export default CtaBanner;