import React, { useState, useEffect } from 'react';
import { Language } from '../App';
import WhatsAppIcon from './icons/WhatsAppIcon';
import XMarkIcon from './icons/XMarkIcon';
import FabPhoneIcon from './icons/FabPhoneIcon';
import UserIcon from './icons/UserIcon';

interface FloatingButtonProps {
    t: any;
    language: Language;
}

const FloatingButton: React.FC<FloatingButtonProps> = ({ t }) => {
    const [isOpen, setIsOpen] = useState(false);
    const [pulse, setPulse]   = useState(true);

    useEffect(() => {
        if (isOpen) setPulse(false);
    }, [isOpen]);

    const contacts = t.salesContacts || [];
    const firstContact = contacts[0];

    const waUrl = (phone: string, msg?: string) => {
        const clean = phone.replace(/\D/g, '');
        const num   = clean.startsWith('0') ? `62${clean.slice(1)}` : clean;
        const text  = msg || t.floatingButton?.whatsappMessage || '';
        return `https://wa.me/${num}?text=${encodeURIComponent(text)}`;
    };

    return (
        <>
            {/* ── MOBILE: tombol WA langsung ── */}
            <div className="md:hidden fixed bottom-24 right-4 z-50">
                <a
                    href={waUrl(firstContact?.phone || '', firstContact?.whatsappMessage)}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="relative flex items-center justify-center w-14 h-14 bg-green-500 rounded-full shadow-xl"
                    aria-label="Chat WhatsApp"
                >
                    {pulse && (
                        <>
                            <span className="absolute inset-0 rounded-full bg-green-400 animate-ping opacity-75"></span>
                            <span className="absolute inset-0 rounded-full bg-green-300 animate-ping opacity-50" style={{ animationDelay: '0.3s' }}></span>
                        </>
                    )}
                    <WhatsAppIcon className="w-7 h-7 text-white relative z-10" />
                </a>
            </div>

            {/* ── DESKTOP: popup panel ── */}
            <div className="hidden md:block fixed bottom-6 right-6 z-50">
                {isOpen && <div className="fixed inset-0" onClick={() => setIsOpen(false)} />}

                {/* Panel */}
                <div className={`absolute bottom-20 right-0 w-80 transition-all duration-300 ease-out origin-bottom-right ${
                    isOpen ? 'opacity-100 scale-100 translate-y-0' : 'opacity-0 scale-95 translate-y-2 pointer-events-none'
                }`}>
                    <div className="bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100">

                        {/* Header hijau */}
                        <div className="bg-green-500 px-5 py-4 flex items-center gap-3">
                            <div className="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
                                <WhatsAppIcon className="w-6 h-6 text-white" />
                            </div>
                            <div className="flex-1 min-w-0">
                                <p className="text-white font-bold text-base leading-tight truncate">
                                    {t.floatingButton?.title || 'Hubungi kami via Whatsapp'}
                                </p>
                                <p className="text-green-100 text-xs mt-0.5">Biasanya membalas dalam beberapa menit</p>
                            </div>
                            <button onClick={() => setIsOpen(false)} className="ml-auto text-white/80 hover:text-white transition-colors flex-shrink-0">
                                <XMarkIcon className="w-5 h-5" />
                            </button>
                        </div>

                        {/* Daftar kontak */}
                        <div className="p-4 space-y-2">
                            {contacts.length === 0 && (
                                <p className="text-gray-400 text-sm text-center py-2">Belum ada kontak</p>
                            )}
                            {contacts.map((contact: any, idx: number) => (
                                <div key={contact.id || idx} className="flex items-center gap-3 p-3 rounded-xl bg-gray-50 hover:bg-gray-100 transition-colors">
                                    <div className="w-9 h-9 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                        <UserIcon className="w-5 h-5 text-green-600" />
                                    </div>
                                    <div className="flex-1 min-w-0">
                                        <p className="font-semibold text-gray-800 text-sm truncate">{contact.name}</p>
                                        <p className="text-gray-500 text-xs">{contact.phone}</p>
                                    </div>
                                    <div className="flex gap-1.5 flex-shrink-0">
                                        <a
                                            href={waUrl(contact.phone, contact.whatsappMessage)}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="w-8 h-8 bg-green-500 hover:bg-green-600 text-white rounded-full flex items-center justify-center transition-colors shadow-sm"
                                            title="Chat WhatsApp"
                                        >
                                            <WhatsAppIcon className="w-4 h-4" />
                                        </a>
                                        <a
                                            href={`tel:${contact.phone}`}
                                            className="w-8 h-8 bg-gray-200 hover:bg-gray-300 text-gray-600 rounded-full flex items-center justify-center transition-colors"
                                            title="Telepon"
                                        >
                                            <FabPhoneIcon className="w-4 h-4" />
                                        </a>
                                    </div>
                                </div>
                            ))}
                        </div>

                        {/* CTA utama — hanya jika ada kontak */}
                        {firstContact && (
                            <div className="px-4 pb-4">
                                <a
                                    href={waUrl(firstContact.phone, firstContact.whatsappMessage)}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="flex items-center justify-center gap-2 w-full py-3 bg-green-500 hover:bg-green-600 text-white font-bold rounded-xl transition-colors shadow-md"
                                >
                                    <WhatsAppIcon className="w-5 h-5" />
                                    Chat via WhatsApp
                                </a>
                            </div>
                        )}
                    </div>
                </div>

                {/* Tombol utama */}
                <button
                    onClick={() => setIsOpen(!isOpen)}
                    aria-label={isOpen ? 'Tutup' : 'Buka kontak'}
                    aria-expanded={isOpen}
                    className="relative w-16 h-16 rounded-full flex items-center justify-center shadow-2xl focus:outline-none"
                    style={{ background: 'linear-gradient(135deg, #25d366, #128c7e)' }}
                >
                    {pulse && !isOpen && (
                        <>
                            <span className="absolute inset-0 rounded-full bg-green-400 animate-ping opacity-60"></span>
                            <span className="absolute inset-0 rounded-full bg-green-300 animate-ping opacity-40" style={{ animationDelay: '0.5s' }}></span>
                        </>
                    )}
                    <span className="absolute inset-0 rounded-full ring-2 ring-green-300 ring-offset-2 opacity-70"></span>
                    <span className={`relative z-10 transition-all duration-300 ${isOpen ? 'rotate-90 scale-90' : 'scale-100'}`}>
                        {isOpen ? <XMarkIcon className="w-7 h-7 text-white" /> : <WhatsAppIcon className="w-8 h-8 text-white" />}
                    </span>
                </button>

                {/* Tooltip */}
                {!isOpen && (
                    <div className="absolute bottom-1 right-[4.5rem] whitespace-nowrap pointer-events-none">
                        <span className="bg-gray-900 text-white text-xs font-semibold px-3 py-1.5 rounded-full shadow-lg">
                            💬 Chat Sekarang
                        </span>
                    </div>
                )}
            </div>
        </>
    );
};

export default FloatingButton;
