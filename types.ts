
export enum Page {
    Home = 'HOME',
    Services = 'SERVICES',
    Company = 'COMPANY',
    Blog = 'BLOG',
    Products = 'PRODUCTS',
    Projects = 'PROJECTS',
    Contact = 'CONTACT',

    // Fallback/Legacy
    Portfolio = 'PRODUCTS',

    // Dynamic service detail page — supports any slug from database
    ServiceDetail = 'SERVICE_DETAIL',

    // Legacy hardcoded (kept for backward compat)
    InteriorDesign = 'INTERIOR_DESIGN',
    Construction = 'CONSTRUCTION',
    Architecture = 'ARCHITECTURE',
    CustomFurniture = 'CUSTOM_FURNITURE',
    ProjectManagement = 'PROJECT_MANAGEMENT',
    LandscapeDesign = 'LANDSCAPE_DESIGN',
    JasaInstalasi = 'JASA_INSTALASI',
}

export interface PortfolioProject {
    id: string;
    clientName: string;
    coverImage: string;
    alt: string;
    type: 'image' | 'video';
    gallery: string[];
}
