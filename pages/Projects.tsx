import React, { useState } from 'react';
import { PortfolioProject } from '../types';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faXmark } from '@fortawesome/free-solid-svg-icons';

interface ProjectsProps {
    t: any;
}

const Projects: React.FC<ProjectsProps> = ({ t }) => {
    const [selectedProject, setSelectedProject] = useState<PortfolioProject | null>(null);
    const projects = t.projectsData || [];

    return (
        <div className="py-16 bg-white animate-fade-in">
            <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                <div className="text-center">
                    <h1 className="text-4xl font-extrabold text-menara-dark-800">{t.projects?.title || 'Proyek Kami'}</h1>
                    <p className="mt-4 max-w-2xl mx-auto text-xl text-gray-500">{t.projects?.subtitle || 'Jelajahi portofolio hasil pemasangan dan proyek yang telah kami selesaikan.'}</p>
                </div>

                {projects.length === 0 ? (
                    <div className="text-center py-20">
                        <p className="text-gray-400">Belum ada proyek yang ditambahkan.</p>
                    </div>
                ) : (
                    <div className="mt-12 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        {projects.map((item: PortfolioProject) => (
                            <button
                                key={item.id}
                                onClick={() => setSelectedProject(item)}
                                className="group relative aspect-square overflow-hidden rounded-xl bg-gray-100 shadow-md focus:outline-none"
                            >
                                <img src={item.coverImage} alt={item.alt} className="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" />
                                <div className="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-3">
                                    <p className="text-white font-bold text-sm text-left">{item.clientName || item.alt}</p>
                                </div>
                            </button>
                        ))}
                    </div>
                )}
            </div>

            {selectedProject && (
                <div className="fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4" onClick={() => setSelectedProject(null)}>
                    <div className="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col" onClick={(e) => e.stopPropagation()}>
                        <div className="p-4 flex justify-between items-center border-b flex-shrink-0">
                            <h2 className="text-xl font-bold text-menara-dark-800">{selectedProject.clientName || selectedProject.alt}</h2>
                            <button onClick={() => setSelectedProject(null)} className="text-gray-500 hover:text-gray-800">
                                <FontAwesomeIcon icon={faXmark} className="w-7 h-7" />
                            </button>
                        </div>
                        <div className="overflow-y-auto p-4 md:p-6">
                            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                {selectedProject.gallery.map((src, i) => (
                                    <div key={i} className="overflow-hidden rounded-lg aspect-video">
                                        <img src={src} alt={`${selectedProject.alt} ${i + 1}`} className="w-full h-full object-cover" />
                                    </div>
                                ))}
                                {selectedProject.gallery.length === 0 && (
                                    <p className="col-span-2 text-center text-gray-400 py-8">{t.ui?.galleryComingSoon || 'Galeri untuk proyek ini akan segera hadir.'}</p>
                                )}
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default Projects;
