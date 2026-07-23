import React from 'react';
import { Language } from '../App';
import SparklesIcon from '../components/icons/SparklesIcon';
import ShieldCheckIcon from '../components/icons/ShieldCheckIcon';
import UsersIcon from '../components/icons/UsersIcon';
import ClipboardDocumentCheckIcon from '../components/icons/ClipboardDocumentCheckIcon';

const iconMap: { [key: string]: React.FC<{ className?: string }> } = {
    SparklesIcon,
    ShieldCheckIcon,
    UsersIcon,
    ClipboardDocumentCheckIcon
};

interface CompanyProps {
    t: any;
    language: Language;
}

const Company: React.FC<CompanyProps> = ({ t, language }) => {
    return (
        <div className="bg-white animate-fade-in">
            {/* Hero Section */}
            <section className="bg-menara-dark-800 text-white py-20">
                <div className="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h1 className="text-4xl lg:text-5xl font-extrabold">{t.company.title} {t.companyProfile.name}</h1>
                    <p className="mt-4 text-xl text-menara-light-300 max-w-3xl mx-auto">{t.companyProfile.about}</p>
                </div>
            </section>

            {/* Values Section */}
            <section className="py-20">
                <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="text-center">
                        <h2 className="text-3xl font-extrabold text-menara-dark-900">{t.company.valuesTitle}</h2>
                        <p className="mt-4 max-w-2xl mx-auto text-xl text-gray-600">
                           {t.company.valuesSubtitle}
                        </p>
                    </div>
                    <div className="mt-16 grid grid-cols-2 gap-x-6 gap-y-10 lg:grid-cols-4 lg:gap-10">
                        {t.companyValues.map((value: any) => {
                            const Icon = iconMap[value.icon];
                            return (
                                <div key={value.title} className="text-center">
                                    <div className="flex items-center justify-center h-16 w-16 rounded-full bg-menara-red-100 text-menara-red-700 mx-auto mb-6">
                                        {Icon && <Icon className="w-8 h-8" />}
                                    </div>
                                    <h3 className="text-xl font-bold text-menara-dark-800">{value.title}</h3>
                                    <p className="mt-2 text-gray-600">{value.description}</p>
                                </div>
                            );
                        })}
                    </div>
                </div>
            </section>

            {/* Team Section */}
            <section className="py-20 bg-menara-light-200">
                <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="text-center">
                        <h2 className="text-3xl font-extrabold text-menara-dark-900">{t.company.teamTitle}</h2>
                        <p className="mt-4 max-w-2xl mx-auto text-xl text-gray-600">
                           {t.company.teamSubtitle}
                        </p>
                    </div>
                    <div className="mt-16 grid gap-12 sm:grid-cols-2 lg:grid-cols-3">
                        {t.teamMembers.map((member: any) => (
                            <div key={member.name} className="text-center">
                                <img className="w-32 h-32 rounded-full mx-auto shadow-lg object-cover" src={member.imageUrl} alt={member.name} />
                                <h3 className="mt-6 text-xl font-bold text-menara-dark-800">{member.name}</h3>
                                <p className="text-menara-gold-700 font-semibold">{member.role}</p>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        </div>
    );
};

export default Company;