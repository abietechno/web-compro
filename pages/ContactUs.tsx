import React from 'react';
import { Language } from '../App';
import PhoneIcon from '../components/icons/PhoneIcon';
import MailIcon from '../components/icons/MailIcon';
import MapPinIcon from '../components/icons/MapPinIcon';

interface ContactUsProps {
    t: any;
    language: Language;
}

const ContactUs: React.FC<ContactUsProps> = ({ t, language }) => {
    return (
        <div className="bg-white overflow-x-hidden">
            <div className="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div className="text-center opacity-0 animate-fade-in-up">
                    <h1 className="text-4xl font-extrabold text-menara-dark-800">{t.contact.title}</h1>
                    <p className="mt-4 max-w-2xl mx-auto text-xl text-gray-500">
                       {t.contact.subtitle}
                    </p>
                </div>

                <div className="mt-16 grid grid-cols-1 md:grid-cols-2 gap-12">
                    <div className="bg-menara-dark-800 text-white rounded-lg p-8 opacity-0 animate-fade-in-up" style={{ animationDelay: '0.2s' }}>
                        <h2 className="text-2xl font-bold mb-6">{t.contact.infoTitle}</h2>
                        <div className="space-y-6">
                            <div className="flex items-start">
                                <MapPinIcon />
                                <div className="ml-4">
                                    <h3 className="font-semibold">{t.contact.addressLabel}</h3>
                                    <p className="text-menara-light-300">{t.companyProfile.address}</p>
                                </div>
                            </div>
                            <div className="flex items-start">
                                <PhoneIcon />
                                <div className="ml-4">
                                    <h3 className="font-semibold">{t.contact.phoneLabel}</h3>
                                    <p className="text-menara-light-300">{t.companyProfile.phone}</p>
                                </div>
                            </div>
                            <div className="flex items-start">
                                <MailIcon />
                                <div className="ml-4">
                                    <h3 className="font-semibold">{t.contact.emailLabel}</h3>
                                    <p className="text-menara-light-300">{t.companyProfile.email}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="bg-gray-50 p-8 rounded-lg opacity-0 animate-fade-in-up" style={{ animationDelay: '0.4s' }}>
                        <h2 className="text-2xl font-bold mb-6 text-menara-dark-800">{t.contact.formTitle}</h2>
                        <form onSubmit={(e) => e.preventDefault()}>
                            <div className="space-y-4">
                                <div>
                                    <label htmlFor="name" className="sr-only">{t.contact.formName}</label>
                                    <input type="text" name="name" id="name" placeholder={t.contact.formName} className="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-menara-red-500 focus:border-menara-red-500" />
                                </div>
                                <div>
                                    <label htmlFor="email" className="sr-only">{t.contact.formEmail}</label>
                                    <input type="email" name="email" id="email" placeholder={t.contact.formEmail} className="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-menara-red-500 focus:border-menara-red-500" />
                                </div>
                                <div>
                                    <label htmlFor="message" className="sr-only">{t.contact.formMessage}</label>
                                    <textarea name="message" id="message" rows={4} placeholder={t.contact.formMessagePlaceholder} className="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-menara-red-500 focus:border-menara-red-500"></textarea>
                                </div>
                                <div>
                                    <button type="submit" className="w-full px-6 py-3 bg-menara-dark-800 text-white font-bold rounded-md hover:bg-menara-dark-700 transition duration-300">
                                        {t.contact.formSubmitBtn}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div className="mt-8 opacity-0 animate-fade-in-up" style={{ animationDelay: '0.6s' }}>
                {(() => {
                    const mapsUrl = t.companyProfile.googleMapsEmbedUrl || '';
                    // Hanya render iframe jika URL valid dari google.com
                    if (!mapsUrl || !mapsUrl.startsWith('https://www.google.com/maps')) {
                        return (
                            <div className="w-full h-64 bg-gray-100 flex flex-col items-center justify-center text-gray-400 rounded-lg gap-2">
                                <span className="text-4xl">📍</span>
                                <p className="text-sm">Google Maps belum dikonfigurasi.</p>
                                <p className="text-xs">Masukkan URL embed maps di Admin → Company Profile → WhatsApp & Maps</p>
                            </div>
                        );
                    }
                    return (
                        <iframe
                            key={mapsUrl}
                            src={mapsUrl}
                            width="100%"
                            height="450"
                            style={{ border: 0 }}
                            allowFullScreen
                            loading="lazy"
                            referrerPolicy="no-referrer-when-downgrade"
                            title={`Lokasi ${t.companyProfile.name}`}
                            sandbox="allow-scripts allow-same-origin allow-popups"
                        />
                    );
                })()}
            </div>
        </div>
    );
};

export default ContactUs;