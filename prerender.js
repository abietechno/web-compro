import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import puppeteer from 'puppeteer';
import express from 'express';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const PORT = 3010;
const DIST_DIR = path.join(__dirname, 'dist');
const LOCAL_API_URL = 'http://localhost/bintanglima/backend/api/index.php?path=content&lang=id';

const STATIC_ROUTES = [
  '/',
  '/layanan',
  '/produk',
  '/proyek',
  '/tentang',
  '/kontak',
];

const FALLBACK_SLUGS = [
  'desain-interior',
  'konstruksi',
  'arsitektur',
  'furnitur-kustom',
  'manajemen-proyek',
  'desain-landscape',
];

async function getDynamicData() {
  const defaultSiteUrl = 'https://bintanglimasolutions.com';
  try {
    console.log(`[Prerender] Menghubungi API lokal untuk mendapatkan data layanan...`);
    const res = await fetch(LOCAL_API_URL);
    if (!res.ok) throw new Error(`HTTP error ${res.status}`);
    
    const data = await res.json();
    const services = data.services || [];
    const siteUrl = data.siteSettings?.siteUrl || defaultSiteUrl;
    
    if (services.length === 0) {
      console.log(`[Prerender] Data layanan kosong di API, menggunakan fallback.`);
      return {
        dynamicRoutes: FALLBACK_SLUGS.map(slug => `/layanan/${slug}`),
        siteUrl
      };
    }
    
    console.log(`[Prerender] Ditemukan ${services.length} layanan dari API.`);
    return {
      dynamicRoutes: services.map(s => `/layanan/${s.slug}`),
      siteUrl
    };
  } catch (err) {
    console.log(`[Prerender] Gagal menghubungi API (${err.message}). Menggunakan fallback data.`);
    return {
      dynamicRoutes: FALLBACK_SLUGS.map(slug => `/layanan/${slug}`),
      siteUrl: defaultSiteUrl
    };
  }
}

async function run() {
  // 1. Jalankan Express Server sementara
  const app = express();
  
  // Serve static assets dari dist
  app.use(express.static(DIST_DIR));
  
  // Fallback ke index.html untuk semua request path agar router client-side React berfungsi di Puppeteer
  app.get('*', (req, res) => {
    res.sendFile(path.join(DIST_DIR, 'index.html'));
  });
  
  const server = app.listen(PORT, async () => {
    console.log(`[Prerender] Server lokal sementara berjalan di http://localhost:${PORT}`);
    
    try {
      // 2. Ambil daftar rute dinamis dan siteUrl dari DB
      const { dynamicRoutes, siteUrl } = await getDynamicData();
      const routes = [...STATIC_ROUTES, ...dynamicRoutes];
      
      console.log(`[Prerender] Memulai proses render untuk rute berikut:`);
      console.log(routes);
      
      // 3. Jalankan Puppeteer
      const browser = await puppeteer.launch({
        headless: 'new',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
      });
      
      const page = await browser.newPage();
      
      // Mengatur viewport agar representatif
      await page.setViewport({ width: 1280, height: 800 });
      
      for (const route of routes) {
        const url = `http://localhost:${PORT}${route}`;
        console.log(`[Prerender] Merayapi ${url}...`);
        
        await page.goto(url, { waitUntil: 'networkidle0', timeout: 30000 });
        
        // Menunggu sampai loader spinner 'animate-spin' menghilang (artinya data API selesai dimuat)
        try {
          await page.waitForFunction(() => !document.querySelector('.animate-spin'), { timeout: 10000 });
          // Tunggu sebentar tambahan agar transisi loading halus selesai
          await new Promise(resolve => setTimeout(resolve, 500));
        } catch (e) {
          console.warn(`[Prerender] Peringatan: Menunggu loading spinner hilang di rute ${route} timeout. Melanjutkan dump HTML.`);
        }
        
        // Ambil HTML ter-render penuh
        const html = await page.content();
        
        // Tentukan path penyimpanan file HTML statis
        let outputFilePath;
        if (route === '/') {
          outputFilePath = path.join(DIST_DIR, 'index.html');
        } else {
          // Buat subdirektori (misal /dist/layanan/index.html)
          const routeDir = path.join(DIST_DIR, route);
          if (!fs.existsSync(routeDir)) {
            fs.mkdirSync(routeDir, { recursive: true });
          }
          outputFilePath = path.join(routeDir, 'index.html');
        }
        
        // Tulis file HTML statis
        fs.writeFileSync(outputFilePath, html, 'utf8');
        console.log(`[Prerender] Berhasil menyimpan file HTML statis ke: ${outputFilePath}`);
      }
      
      await browser.close();
      console.log(`[Prerender] Prerendering HTML selesai.`);

      // 4. Generate sitemap.xml dinamis
      console.log(`[Prerender] Menghasilkan sitemap.xml dinamis untuk domain: ${siteUrl}`);
      let sitemapXml = `<?xml version="1.0" encoding="UTF-8"?>\n`;
      sitemapXml += `<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n`;
      for (const route of routes) {
        const urlPath = route === '/' ? '' : route;
        const fullUrl = `${siteUrl.replace(/\/$/, '')}${urlPath}`;
        const changefreq = route === '/' ? 'weekly' : 'monthly';
        const priority = route === '/' ? '1.0' : (route.startsWith('/layanan') && route !== '/layanan' ? '0.8' : '0.9');
        
        sitemapXml += `  <url>\n`;
        sitemapXml += `    <loc>${fullUrl}</loc>\n`;
        sitemapXml += `    <changefreq>${changefreq}</changefreq>\n`;
        sitemapXml += `    <priority>${priority}</priority>\n`;
        sitemapXml += `  </url>\n`;
      }
      sitemapXml += `</urlset>\n`;

      fs.writeFileSync(path.join(DIST_DIR, 'sitemap.xml'), sitemapXml, 'utf8');
      const PUBLIC_DIR = path.join(__dirname, 'public');
      if (fs.existsSync(PUBLIC_DIR)) {
        fs.writeFileSync(path.join(PUBLIC_DIR, 'sitemap.xml'), sitemapXml, 'utf8');
      }
      console.log(`[Prerender] Berhasil menyimpan sitemap.xml`);

      // 5. Generate robots.txt dinamis
      console.log(`[Prerender] Menghasilkan robots.txt dinamis...`);
      let robotsTxt = `User-agent: *\n`;
      robotsTxt += `Allow: /\n`;
      robotsTxt += `Disallow: /backend/admin/\n`;
      robotsTxt += `Disallow: /backend/config/\n`;
      robotsTxt += `Disallow: /backend/database/\n\n`;
      robotsTxt += `Sitemap: ${siteUrl.replace(/\/$/, '')}/sitemap.xml\n`;

      fs.writeFileSync(path.join(DIST_DIR, 'robots.txt'), robotsTxt, 'utf8');
      if (fs.existsSync(PUBLIC_DIR)) {
        fs.writeFileSync(path.join(PUBLIC_DIR, 'robots.txt'), robotsTxt, 'utf8');
      }
      console.log(`[Prerender] Berhasil menyimpan robots.txt`);
      
      console.log(`[Prerender] Seluruh proses prerendering & generasi SEO selesai dengan sukses!`);
    } catch (error) {
      console.error(`[Prerender] Error terjadi selama proses prerendering:`, error);
    } finally {
      // Tutup server Express sementara
      server.close(() => {
        console.log(`[Prerender] Server lokal sementara telah dimatikan.`);
      });
    }
  });
}

run();
