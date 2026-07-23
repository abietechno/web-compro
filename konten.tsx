import React from 'react';
import { Page, PortfolioProject } from './types';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { 
    faCouch, faBuilding, faCube, faListCheck, faSeedling, 
    faCheck, faHouse, faGrip, faImages, faComments, faBoxOpen, faBriefcase
} from '@fortawesome/free-solid-svg-icons';

// Define icons using FontAwesome
const commonIcons = {
    interior: <FontAwesomeIcon icon={faCouch} />,
    construction: <FontAwesomeIcon icon={faBuilding} />,
    architecture: <FontAwesomeIcon icon={faCube} />,
    furniture: <FontAwesomeIcon icon={faCouch} />,
    management: <FontAwesomeIcon icon={faListCheck} />,
    landscape: <FontAwesomeIcon icon={faSeedling} />,
};

const commonPortfolioData = {
    villa: { 
        id: 'desain-villa-modern',
        coverImage: 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80', 
        type: 'image' as 'image' | 'video',
        gallery: [
            'https://images.unsplash.com/photo-1613490493576-7fde63acd811?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80',
            'https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80',
            'https://images.unsplash.com/photo-1600585152225-358ea60c7a09?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80',
            'https://images.unsplash.com/photo-1570129477492-45c003edd2be?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80',
        ]
    },
    facade: { 
        id: 'fasad-rumah-minimalis',
        coverImage: 'https://plus.unsplash.com/premium_photo-1661881396947-8818501ba641?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=774', 
        type: 'image' as 'image' | 'video',
        gallery: [
            'https://images.unsplash.com/photo-1580587771525-78b9dba3b914?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1374&q=80',
            'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80',
        ] 
    },
    livingRoom: { 
        id: 'interior-ruang-keluarga',
        coverImage: 'https://plus.unsplash.com/premium_photo-1661876153603-50c32eac30f6?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=901', 
        type: 'video' as 'image' | 'video',
        gallery: [
            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80',
            'https://images.unsplash.com/photo-1616046229478-9901c5536a45?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1180&q=80',
            'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=958&q=80',
        ]
    },
    kitchen: { 
        id: 'dapur-mewah',
        coverImage: 'https://plus.unsplash.com/premium_photo-1746363361902-29227dc82bca?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=774', 
        type: 'image' as 'image' | 'video',
        gallery: [
            'https://images.unsplash.com/photo-1556912173-3bb406ef7e77?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80',
            'https://images.unsplash.com/photo-1600566753190-17f0e278e154?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80',
            'https://images.unsplash.com/photo-1565393335534-5991285227a2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=736&q=80',
        ]
    },
    apartment: { 
        id: 'desain-apartemen-kota',
        coverImage: 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1380&q=80', 
        type: 'image' as 'image' | 'video',
        gallery: [
            'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1380&q=80',
            'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80',
            'https://images.unsplash.com/photo-1484154218962-a197022b5858?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80',
        ]
    },
    bedroom: { 
        id: 'kamar-tidur-nyaman',
        coverImage: 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80', 
        type: 'image' as 'image' | 'video',
        gallery: [
            'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80',
            'https://images.unsplash.com/photo-1595526114035-0d45ed16da31?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1374&q=80',
            'https://images.unsplash.com/photo-1615875617238-2561556abd6c?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80',
        ]
    },
    office: { 
        id: 'lobi-kantor-modern',
        coverImage: 'https://images.unsplash.com/photo-1572120360610-d971b9d7767c?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80', 
        type: 'image' as 'image' | 'video',
        gallery: [
            'https://images.unsplash.com/photo-1521737852583-dc1b5ab7f682?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=687&q=80',
            'https://images.unsplash.com/photo-1604328698692-f76ea9498e76?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80',
        ]
    },
    workspace: { 
        id: 'ruang-kerja-estetis',
        coverImage: 'https://images.unsplash.com/photo-1533090481720-856c6e3c1fdc?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=687&q=80', 
        type: 'image' as 'image' | 'video',
        gallery: [
            'https://images.unsplash.com/photo-1533090481720-856c6e3c1fdc?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=687&q=80',
        ]
    },
    garden: { 
        id: 'taman-belakang-asri',
        coverImage: 'https://plus.unsplash.com/premium_photo-1661913412680-c274b6fea096?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1031', 
        type: 'image' as 'image' | 'video',
        gallery: [
            'https://plus.unsplash.com/premium_photo-1661913412680-c274b6fea096?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1031',
            'https://plus.unsplash.com/premium_photo-1661913412680-c274b6fea096?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1031',
            'https://plus.unsplash.com/premium_photo-1661913412680-c274b6fea096?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1031',
            'https://plus.unsplash.com/premium_photo-1661913412680-c274b6fea096?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1031',
            'https://plus.unsplash.com/premium_photo-1661913412680-c274b6fea096?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1031',
            'https://plus.unsplash.com/premium_photo-1661913412680-c274b6fea096?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1031',
            'https://plus.unsplash.com/premium_photo-1661913412680-c274b6fea096?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1031',
            'https://plus.unsplash.com/premium_photo-1661913412680-c274b6fea096?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1031',
        ]
    },
};

export const translations = {
    id: {
        companyProfile: {
            name: '',
            tagline: '',
            logoUrl: '/images/logo/logo.png',
            address: '',
            phone: '',
            email: '',
            about: '',
            googleMapsEmbedUrl: ''
        },
        servicesMenuData: [
            { page: Page.InteriorDesign, label: '', description: '', icon: commonIcons.interior, imageUrl: '' },
            { page: Page.Construction, label: '', description: '', icon: commonIcons.construction, imageUrl: '' },
            { page: Page.Architecture, label: '', description: '', icon: commonIcons.architecture, imageUrl: '' },
            { page: Page.CustomFurniture, label: '', description: '', icon: commonIcons.furniture, imageUrl: '' },
            { page: Page.ProjectManagement, label: '', description: '', icon: commonIcons.management, imageUrl: '' },
            { page: Page.LandscapeDesign, label: '', description: '', icon: commonIcons.landscape, imageUrl: '' },
        ],
        whyChooseUs: [],
        testimonials: [],
        portfolioData: [
            { ...commonPortfolioData.villa, clientName: 'Klien: Desain Villa Modern', alt: 'Desain Villa Modern' },
            { ...commonPortfolioData.facade, clientName: 'Klien: Fasad Rumah Minimalis', alt: 'Fasad Rumah Minimalis' },
            { ...commonPortfolioData.livingRoom, clientName: 'Klien: Interior Ruang Keluarga', alt: 'Interior Ruang Keluarga' },
            { ...commonPortfolioData.kitchen, clientName: 'Klien: Dapur Mewah', alt: 'Dapur Mewah' },
            { ...commonPortfolioData.apartment, clientName: 'Klien: Desain Apartemen Kota', alt: 'Desain Apartemen Kota' },
            { ...commonPortfolioData.bedroom, clientName: 'Klien: Kamar Tidur Nyaman', alt: 'Kamar Tidur Nyaman' },
            { ...commonPortfolioData.office, clientName: 'Klien: Lobi Kantor Modern', alt: 'Lobi Kantor Modern' },
            { ...commonPortfolioData.workspace, clientName: 'Klien: Ruang Kerja Estetis', alt: 'Ruang Kerja Estetis' },
            { ...commonPortfolioData.garden, clientName: 'Klien: Taman Belakang Asri', alt: 'Taman Belakang Asri' },
        ],
        teamMembers: [],
        companyValues: [
            { title: 'Inovasi', description: 'Kami selalu mencari solusi kreatif dan teknologi terbaru.', icon: 'SparklesIcon' },
            { title: 'Integritas', description: 'Kejujuran dan transparansi adalah pondasi kami.', icon: 'ShieldCheckIcon' },
            { title: 'Kolaborasi', description: 'Kami percaya pada kekuatan kerja tim, baik internal maupun dengan klien.', icon: 'UsersIcon' },
            { title: 'Kualitas', description: 'Komitmen kami adalah memberikan hasil terbaik tanpa kompromi.', icon: 'ClipboardDocumentCheckIcon' },
        ],
        blogPosts: [],
        serviceDetails: {
            [Page.InteriorDesign]: { title: "Desain Interior", description: "Kami mengubah ruang biasa menjadi luar biasa. Tim desainer interior kami berkolaborasi dengan Anda untuk menciptakan lingkungan yang mencerminkan gaya pribadi Anda sambil memaksimalkan fungsionalitas dan kenyamanan.", imageUrl: "https://images.unsplash.com/photo-1618220179428-22790b461013?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=687&q=80", features: ["Konsep dan Perencanaan Tata Ruang", "Pemilihan Warna, Material, dan Pencahayaan", "Desain Furnitur Kustom", "Visualisasi 3D Realistis", "Manajemen Proyek dari Awal hingga Akhir"], portfolio: [commonPortfolioData.villa, commonPortfolioData.kitchen, commonPortfolioData.apartment, commonPortfolioData.livingRoom] },
            [Page.Construction]: { title: "Konstruksi", description: "Dengan pengalaman bertahun-tahun, kami menyediakan layanan konstruksi berkualitas tinggi untuk berbagai jenis bangunan, dari residensial hingga komersial. Kami menjamin ketahanan, keamanan, dan ketepatan waktu.", imageUrl: "https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80", features: ["Pembangunan Baru", "Renovasi dan Perluasan", "Manajemen Konstruksi", "Kontrol Kualitas yang Ketat", "Kepatuhan Terhadap Standar Keselamatan"], portfolio: [commonPortfolioData.facade, commonPortfolioData.villa, commonPortfolioData.office, commonPortfolioData.apartment] },
            [Page.Architecture]: { title: "Arsitektur", description: "Tim arsitek kami menciptakan desain yang tidak hanya indah secara visual tetapi juga berkelanjutan dan efisien. Kami memadukan kreativitas dengan keahlian teknis untuk menghasilkan solusi arsitektur yang inovatif.", imageUrl: "https://images.unsplash.com/photo-1487958449943-2429e8be8625?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80", features: ["Desain Konseptual dan Studi Kelayakan", "Gambar Kerja Detail", "Pengurusan Izin Mendirikan Bangunan (IMB)", "Desain Berkelanjutan (Green Design)", "Integrasi dengan Desain Lanskap dan Interior"], portfolio: [commonPortfolioData.villa, commonPortfolioData.facade, commonPortfolioData.office, commonPortfolioData.garden] },
            [Page.CustomFurniture]: { title: "Furnitur Kustom", description: "Kami merancang dan membuat furnitur yang disesuaikan dengan kebutuhan, gaya, dan ukuran ruang Anda. Dapatkan perabotan unik yang tidak akan Anda temukan di tempat lain.", imageUrl: "https://images.unsplash.com/photo-1592078615290-033ee584e267?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1560&q=80", features: ["Konsultasi Desain Furnitur", "Pemilihan Material Premium", "Pengerjaan oleh Pengrajin Berpengalaman", "Kitchen Sets, Lemari, Meja, dll.", "Finishing Berkualitas Tinggi"], portfolio: [commonPortfolioData.kitchen, commonPortfolioData.bedroom, commonPortfolioData.livingRoom, commonPortfolioData.workspace] },
            [Page.ProjectManagement]: { title: "Manajemen Proyek", description: "Layanan manajemen proyek kami memastikan proyek Anda berjalan sesuai rencana, anggaran, dan jadwal. Kami mengoordinasikan semua aspek, dari perencanaan hingga serah terima.", imageUrl: "https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1374&q=80", features: ["Perencanaan dan Penjadwalan Proyek", "Manajemen Anggaran dan Biaya", "Pengadaan dan Manajemen Kontraktor", "Pengawasan Lapangan", "Pelaporan Progres Proyek secara Berkala"], portfolio: [commonPortfolioData.office, commonPortfolioData.villa, commonPortfolioData.facade, commonPortfolioData.apartment] },
            [Page.LandscapeDesign]: { title: "Desain Lanskap", description: "Ciptakan ruang luar yang harmonis dan fungsional. Kami merancang taman, halaman, dan area outdoor lainnya untuk meningkatkan keindahan dan nilai properti Anda.", imageUrl: "https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80", features: ["Desain Taman dan Area Hijau", "Pemilihan Tanaman yang Sesuai Iklim", "Instalasi Hardscape (Jalan Setapak, Teras, dll.)", "Sistem Irigasi dan Pencahayaan Taman", "Perawatan Lanskap"], portfolio: [commonPortfolioData.garden, commonPortfolioData.villa, commonPortfolioData.facade, commonPortfolioData.apartment] },
        },
        ui: {
            contactConsultant: "Hubungi Konsultan",
            viewDetails: "Lihat Detail",
            learnMore: "Pelajari Lebih Lanjut",
            allRightsReserved: "",
            services: "Layanan",
            company: "Perusahaan",
            contactUs: "Hubungi Kami",
            prevTestimonial: "Testimonial sebelumnya",
            nextTestimonial: "Testimonial berikutnya",
            goToTestimonial: "Ke testimonial",
            image: "gambar",
            galleryComingSoon: "Galeri untuk proyek ini akan segera hadir.",
            locationOf: "Lokasi",
        },
        home: {
            heroTitle: '',
            heroSubtitle: "",
            exploreServicesBtn: "Jelajahi Layanan",
            viewPortfolioBtn: "Lihat Portfolio",
            latestPortfolioTitle: "Portfolio Terbaru",
            latestPortfolioSubtitle: "",
            viewAllProjectsBtn: "Lihat Semua Proyek",
            featuredServicesTitle: "Layanan Unggulan Kami",
            featuredServicesSubtitle: "",
            aboutTitle: "Tentang Kami",
            moreAboutUsBtn: "Selengkapnya Tentang Kami",
            teamAlt: "Tim Profesional",
            testimonialsTitle: "Apa Kata Klien Kami",
            testimonialsSubtitle: "Kepercayaan dan kepuasan Anda adalah prioritas utama kami.",
        },
        products: {
            title: "Produk Kami",
            subtitle: "Jelajahi produk-produk berkualitas tinggi kami untuk solusi parkir dan keamanan terbaik.",
        },
        projects: {
            title: "Proyek Kami",
            subtitle: "Jelajahi portofolio proyek pengerjaan dan instalasi yang telah kami selesaikan.",
        },
        portfolio: {
            title: "Produk Kami",
            subtitle: "Jelajahi produk-produk berkualitas tinggi kami untuk solusi parkir dan keamanan terbaik.",
        },
        company: {
            title: "Tentang",
            valuesTitle: "Nilai-Nilai Kami",
            valuesSubtitle: "Prinsip yang memandu setiap keputusan dan tindakan kami.",
            teamTitle: "Tim Profesional Kami",
            teamSubtitle: "Bertemu dengan para ahli di balik kesuksesan proyek-proyek kami.",
        },
        blog: {
            title: "Blog & Wawasan",
            subtitle: "Baca artikel terbaru kami tentang desain, konstruksi, dan tren arsitektur.",
        },
        contact: {
            title: "Hubungi Kami",
            subtitle: "Kami siap membantu mewujudkan proyek Anda. Jangan ragu untuk menghubungi kami melalui informasi di bawah ini atau kirimkan pesan.",
            infoTitle: "Informasi Kontak",
            addressLabel: "Alamat Kantor",
            phoneLabel: "Telepon",
            emailLabel: "Email",
            formTitle: "Kirim Pesan Cepat",
            formName: "Nama Anda",
            formEmail: "Email Anda",
            formMessage: "Pesan",
            formMessagePlaceholder: "Ceritakan tentang proyek Anda",
            formSubmitBtn: "Kirim Pesan",
        },
        servicesPage: {
            title: "Layanan Desain & Konstruksi",
            subtitle: "Kami menyediakan solusi terintegrasi untuk setiap aspek proyek Anda, dari konsep desain hingga konstruksi akhir, memastikan kualitas dan kepuasan di setiap tahap.",
        },
        serviceDetail: {
            whatWeOffer: "Apa yang Kami Tawarkan",
            whatWeOfferSubtitle: "Kami menyediakan layanan komprehensif untuk memastikan semua aspek proyek Anda ditangani oleh para ahli.",
        },
        cta: {
            title: "Siap Mewujudkan Proyek Impian Anda?",
            subtitle: "Hubungi kami hari ini untuk konsultasi gratis dan mulailah perjalanan Anda bersama tim ahli kami.",
            button: "Hubungi Konsultan Sekarang"
        },
        floatingButton: {
            whatsappMessage: "Halo, saya ingin bertanya tentang layanan Anda.",
            title: "Hubungi Konsultan Kami",
            officeLocation: "Lihat Lokasi Kantor",
            openMenu: "Buka menu kontak",
            closeMenu: "Tutup menu kontak",
        },
        salesContacts: [ { name: 'Konsultan Utama', phone: '' }, ],
        navItems: [
            { page: Page.Home, label: 'Beranda' }, 
            { page: Page.Services, label: 'Layanan', subMenu: [] /* will be populated */ }, 
            { page: Page.Products, label: 'Produk' }, 
            { page: Page.Projects, label: 'Proyek' }, 
            { page: Page.Company, label: 'Tentang Kami' }, 
            { page: Page.Contact, label: 'Kontak' },
        ],
        companyLinks: [ 
            { page: Page.Company, label: 'Tentang Kami' }, 
            { page: Page.Products, label: 'Produk' }, 
            { page: Page.Projects, label: 'Proyek' }, 
            { page: Page.Contact, label: 'Hubungi Kami' }, 
        ],
        bottomNavItems: [
            { page: Page.Home, label: 'Beranda', icon: <FontAwesomeIcon icon={faHouse} /> }, 
            { page: Page.Services, label: 'Layanan', icon: <FontAwesomeIcon icon={faGrip} /> }, 
            { page: Page.Products, label: 'Produk', icon: <FontAwesomeIcon icon={faBoxOpen} /> }, 
            { page: Page.Projects, label: 'Proyek', icon: <FontAwesomeIcon icon={faBriefcase} /> }, 
            { page: Page.Contact, label: 'Kontak', icon: <FontAwesomeIcon icon={faComments} /> },
        ]
    },
    en: {
        companyProfile: {
            name: '',
            tagline: '',
            logoUrl: '/images/logo/logo.png',
            address: '',
            phone: '',
            email: '',
            about: '',
            googleMapsEmbedUrl: ''
        },
        servicesMenuData: [
            { page: Page.InteriorDesign, label: '', description: '', icon: commonIcons.interior, imageUrl: '' },
            { page: Page.Construction, label: '', description: '', icon: commonIcons.construction, imageUrl: '' },
            { page: Page.Architecture, label: '', description: '', icon: commonIcons.architecture, imageUrl: '' },
            { page: Page.CustomFurniture, label: '', description: '', icon: commonIcons.furniture, imageUrl: '' },
            { page: Page.ProjectManagement, label: '', description: '', icon: commonIcons.management, imageUrl: '' },
            { page: Page.LandscapeDesign, label: '', description: '', icon: commonIcons.landscape, imageUrl: '' },
        ],
        whyChooseUs: [],
        testimonials: [],
        portfolioData: [
            { ...commonPortfolioData.villa, clientName: 'Client: Modern Villa Design', alt: 'Modern Villa Design' },
            { ...commonPortfolioData.facade, clientName: 'Client: Minimalist House Facade', alt: 'Minimalist House Facade' },
            { ...commonPortfolioData.livingRoom, clientName: 'Client: Living Room Interior', alt: 'Living Room Interior' },
            { ...commonPortfolioData.kitchen, clientName: 'Client: Luxury Kitchen', alt: 'Luxury Kitchen' },
            { ...commonPortfolioData.apartment, clientName: 'Client: Urban Apartment Design', alt: 'Urban Apartment Design' },
            { ...commonPortfolioData.bedroom, clientName: 'Client: Cozy Bedroom', alt: 'Cozy Bedroom' },
            { ...commonPortfolioData.office, clientName: 'Client: Modern Office Lobby', alt: 'Modern Office Lobby' },
            { ...commonPortfolioData.workspace, clientName: 'Client: Aesthetic Workspace', alt: 'Aesthetic Workspace' },
            { ...commonPortfolioData.garden, clientName: 'Client: Lush Backyard Garden', alt: 'Lush Backyard Garden' },
        ],
        teamMembers: [],
        companyValues: [
            { title: 'Innovation', description: 'We always seek creative solutions and the latest technologies.', icon: 'SparklesIcon' },
            { title: 'Integrity', description: 'Honesty and transparency are our foundation.', icon: 'ShieldCheckIcon' },
            { title: 'Collaboration', description: 'We believe in the power of teamwork, both internally and with clients.', icon: 'UsersIcon' },
            { title: 'Quality', description: 'Our commitment is to deliver the best results without compromise.', icon: 'ClipboardDocumentCheckIcon' },
        ],
        blogPosts: [],
        serviceDetails: {
            [Page.InteriorDesign]: { title: "Interior Design", description: "We transform ordinary spaces into extraordinary ones. Our team of interior designers collaborates with you to create an environment that reflects your personal style while maximizing functionality and comfort.", imageUrl: "https://images.unsplash.com/photo-1618220179428-22790b461013?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=687&q=80", features: ["Concept and Space Planning", "Color, Material, and Lighting Selection", "Custom Furniture Design", "Realistic 3D Visualization", "End-to-End Project Management"], portfolio: [commonPortfolioData.villa, commonPortfolioData.kitchen, commonPortfolioData.apartment, commonPortfolioData.livingRoom] },
            [Page.Construction]: { title: "Construction", description: "With years of experience, we provide high-quality construction services for various types of buildings, from residential to commercial. We guarantee durability, safety, and timeliness.", imageUrl: "https://images.unsplash.com/photo-1541888946425-d81bb19240f5?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80", features: ["New Construction", "Renovation and Expansion", "Construction Management", "Strict Quality Control", "Compliance with Safety Standards"], portfolio: [commonPortfolioData.facade, commonPortfolioData.villa, commonPortfolioData.office, commonPortfolioData.apartment] },
            [Page.Architecture]: { title: "Architecture", description: "Our team of architects creates designs that are not only visually beautiful but also sustainable and efficient. We combine creativity with technical expertise to produce innovative architectural solutions.", imageUrl: "https://images.unsplash.com/photo-1487958449943-2429e8be8625?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80", features: ["Conceptual Design and Feasibility Studies", "Detailed Working Drawings", "Building Permit (IMB) Management", "Sustainable (Green) Design", "Integration with Landscape and Interior Design"], portfolio: [commonPortfolioData.villa, commonPortfolioData.facade, commonPortfolioData.office, commonPortfolioData.garden] },
            [Page.CustomFurniture]: { title: "Custom Furniture", description: "We design and create furniture tailored to the needs, style, and size of your space. Get unique furnishings you won't find anywhere else.", imageUrl: "https://images.unsplash.com/photo-1592078615290-033ee584e267?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1560&q=80", features: ["Furniture Design Consultation", "Premium Material Selection", "Crafted by Experienced Artisans", "Kitchen Sets, Wardrobes, Tables, etc.", "High-Quality Finishing"], portfolio: [commonPortfolioData.kitchen, commonPortfolioData.bedroom, commonPortfolioData.livingRoom, commonPortfolioData.workspace] },
            [Page.ProjectManagement]: { title: "Project Management", description: "Our project management services ensure your project runs according to plan, budget, and schedule. We coordinate all aspects, from planning to handover.", imageUrl: "https://images.unsplash.com/photo-1556761175-b413da4baf72?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1374&q=80", features: ["Project Planning and Scheduling", "Budget and Cost Management", "Contractor Procurement and Management", "On-site Supervision", "Regular Project Progress Reporting"], portfolio: [commonPortfolioData.office, commonPortfolioData.villa, commonPortfolioData.facade, commonPortfolioData.apartment] },
            [Page.LandscapeDesign]: { title: "Landscape Design", description: "Create a harmonious and functional outdoor space. We design gardens, yards, and other outdoor areas to enhance the beauty and value of your property.", imageUrl: "https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1470&q=80", features: ["Garden and Green Area Design", "Climate-Appropriate Plant Selection", "Hardscape Installation (Pathways, Patios, etc.)", "Irrigation Systems and Garden Lighting", "Landscape Maintenance"], portfolio: [commonPortfolioData.garden, commonPortfolioData.villa, commonPortfolioData.facade, commonPortfolioData.apartment] },
        },
        ui: {
            contactConsultant: "Contact Consultant",
            viewDetails: "View Details",
            learnMore: "Learn More",
            allRightsReserved: "All rights reserved.",
            services: "Services",
            company: "Company",
            contactUs: "Contact Us",
            prevTestimonial: "Previous testimonial",
            nextTestimonial: "Next testimonial",
            goToTestimonial: "Go to testimonial",
            image: "image",
            galleryComingSoon: "The gallery for this project is coming soon.",
            locationOf: "Location of",
        },
        home: {
            heroTitle: '',
            heroSubtitle: "",
            exploreServicesBtn: "Explore Services",
            viewPortfolioBtn: "View Portfolio",
            latestPortfolioTitle: "Latest Portfolio",
            latestPortfolioSubtitle: "",
            viewAllProjectsBtn: "View All Projects",
            featuredServicesTitle: "Our Featured Services",
            featuredServicesSubtitle: "",
            aboutTitle: "About Us",
            moreAboutUsBtn: "More About Us",
            teamAlt: "Professional Team",
            testimonialsTitle: "What Our Clients Say",
            testimonialsSubtitle: "Your trust and satisfaction are our top priorities.",
        },
        products: {
            title: "Our Products",
            subtitle: "Explore our high-quality products for the best parking and security solutions.",
        },
        projects: {
            title: "Our Projects",
            subtitle: "Explore our portfolio of completed projects and installation works.",
        },
        portfolio: {
            title: "Our Products",
            subtitle: "Explore our high-quality products for the best parking and security solutions.",
        },
        company: {
            title: "About",
            valuesTitle: "Our Values",
            valuesSubtitle: "The principles that guide our every decision and action.",
            teamTitle: "Our Professional Team",
            teamSubtitle: "Meet the experts behind the success of our projects.",
        },
        blog: {
            title: "Blog & Insights",
            subtitle: "Read our latest articles on design, construction, and architectural trends.",
        },
        contact: {
            title: "Contact Us",
            subtitle: "We are ready to help bring your project to life. Feel free to contact us using the information below or send us a message.",
            infoTitle: "Contact Information",
            addressLabel: "Office Address",
            phoneLabel: "Phone",
            emailLabel: "Email",
            formTitle: "Send a Quick Message",
            formName: "Your Name",
            formEmail: "Your Email",
            formMessage: "Message",
            formMessagePlaceholder: "Tell us about your project",
            formSubmitBtn: "Send Message",
        },
        servicesPage: {
            title: "Design & Construction Services",
            subtitle: "We provide integrated solutions for every aspect of your project, from design concept to final construction, ensuring quality and satisfaction at every stage.",
        },
        serviceDetail: {
            whatWeOffer: "What We Offer",
            whatWeOfferSubtitle: "We provide comprehensive services to ensure all aspects of your project are handled by experts.",
        },
        cta: {
            title: "Ready to Realize Your Dream Project?",
            subtitle: "Contact us today for a free consultation and start your journey with our expert team.",
            button: "Contact a Consultant Now"
        },
        floatingButton: {
            whatsappMessage: "Hello, I would like to inquire about your services.",
            title: "Contact Our Consultant",
            officeLocation: "View Office Location",
            openMenu: "Open contact menu",
            closeMenu: "Close contact menu",
        },
        salesContacts: [ { name: 'Main Consultant', phone: '' }, ],
        navItems: [
            { page: Page.Home, label: 'Home' }, 
            { page: Page.Services, label: 'Services', subMenu: [] }, 
            { page: Page.Products, label: 'Products' }, 
            { page: Page.Projects, label: 'Projects' }, 
            { page: Page.Company, label: 'About Us' }, 
            { page: Page.Contact, label: 'Contact' },
        ],
        companyLinks: [ 
            { page: Page.Company, label: 'About Us' }, 
            { page: Page.Products, label: 'Products' }, 
            { page: Page.Projects, label: 'Projects' }, 
            { page: Page.Contact, label: 'Contact Us' }, 
        ],
        bottomNavItems: [
            { page: Page.Home, label: 'Home', icon: <FontAwesomeIcon icon={faHouse} /> }, 
            { page: Page.Services, label: 'Services', icon: <FontAwesomeIcon icon={faGrip} /> }, 
            { page: Page.Products, label: 'Products', icon: <FontAwesomeIcon icon={faBoxOpen} /> }, 
            { page: Page.Projects, label: 'Projects', icon: <FontAwesomeIcon icon={faBriefcase} /> }, 
            { page: Page.Contact, label: 'Contact', icon: <FontAwesomeIcon icon={faComments} /> },
        ]
    }
};

// Populate submenus dynamically
translations.id.navItems[1].subMenu = translations.id.servicesMenuData;
translations.en.navItems[1].subMenu = translations.en.servicesMenuData;


export const ServicePageTemplate: React.FC<{ details: any, t: any }> = ({ details, t }) => {
    if (!details) {
        return (
            <div className="container mx-auto p-8 text-center">
                <h1 className="text-3xl font-bold">Layanan Tidak Ditemukan</h1>
                <p className="mt-4">Maaf, detail untuk layanan ini belum tersedia.</p>
            </div>
        );
    }

    return (
        <div className="bg-white animate-fade-in">
            <section className="relative py-20 lg:py-32 bg-menara-dark-800 text-white">
                <div className="absolute inset-0">
                    <img src={details.imageUrl} alt={details.title} className="w-full h-full object-cover opacity-30" />
                    <div className="absolute inset-0 bg-gradient-to-t from-menara-dark-900 via-menara-dark-900/50 to-transparent"></div>
                </div>
                <div className="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
                    <h1 className="text-4xl lg:text-5xl font-extrabold">{details.title}</h1>
                    <p className="mt-4 text-xl text-menara-light-300 max-w-3xl mx-auto">{details.description}</p>
                </div>
            </section>

            <section className="py-20">
                <div className="container mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="grid lg:grid-cols-2 gap-16 items-center">
                        <div>
                            <h2 className="text-3xl font-extrabold text-menara-dark-900">{t.serviceDetail.whatWeOffer}</h2>
                            <p className="mt-4 text-lg text-gray-600 leading-relaxed">
                                {t.serviceDetail.whatWeOfferSubtitle}
                            </p>
                            <ul className="mt-8 space-y-4">
                                {details.features.map((feature: string) => (
                                     <li key={feature} className="flex items-start">
                                        <div className="flex-shrink-0 pt-1 text-menara-red-500">
                                            <FontAwesomeIcon icon={faCheck} />
                                        </div>
                                        <span className="ml-3 text-lg text-menara-dark-700">{feature}</span>
                                    </li>
                                ))}
                            </ul>
                        </div>
                        <div className="grid grid-cols-2 gap-4">
                            {details.portfolio.map((item: PortfolioProject, index: number) => (
                                <div key={index} className={`rounded-xl overflow-hidden shadow-lg ${index === 0 ? 'col-span-2' : ''}`}>
                                    <img src={item.coverImage} alt={item.alt} className="w-full h-full object-cover" />
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
            </section>
        </div>
    );
};