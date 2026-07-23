import React from 'react';
import { Language } from '../App';

interface BlogProps {
    t: any;
    language: Language;
}

const Blog: React.FC<BlogProps> = ({ t, language }) => {
    return (
        <div className="bg-white py-16 animate-fade-in">
            <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                <div className="text-center">
                    <h1 className="text-4xl font-extrabold text-menara-dark-800">{t.blog.title}</h1>
                    <p className="mt-4 max-w-2xl mx-auto text-xl text-gray-500">
                        {t.blog.subtitle}
                    </p>
                </div>
                <div className="mt-16 max-w-lg mx-auto grid gap-8 lg:grid-cols-3 lg:max-w-none">
                    {t.blogPosts.map((post: any) => (
                        <div key={post.title} className="flex flex-col rounded-2xl shadow-lg overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
                            <div className="flex-shrink-0">
                                <img className="h-56 w-full object-cover" src={post.imageUrl} alt={post.title} />
                            </div>
                            <div className="flex-1 bg-white p-6 flex flex-col justify-between">
                                <div className="flex-1">
                                    <p className="text-sm font-medium text-menara-gold-600">
                                        <a href="#" onClick={e => e.preventDefault()} className="hover:underline">{post.category}</a>
                                    </p>
                                    <a href="#" onClick={e => e.preventDefault()} className="block mt-2">
                                        <p className="text-xl font-semibold text-gray-900">{post.title}</p>
                                        <p className="mt-3 text-base text-gray-500">{post.excerpt}</p>
                                    </a>
                                </div>
                                <div className="mt-6 flex items-center">
                                    <div className="flex-shrink-0">
                                        <img className="h-10 w-10 rounded-full object-cover" src={post.author.imageUrl} alt={post.author.name} />
                                    </div>
                                    <div className="ml-3">
                                        <p className="text-sm font-medium text-gray-900">{post.author.name}</p>
                                        <div className="flex space-x-1 text-sm text-gray-500">
                                            <time dateTime={post.date}>{post.dateFormatted}</time>
                                            <span aria-hidden="true">&middot;</span>
                                            <span>{post.readTime}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </div>
    );
};

export default Blog;