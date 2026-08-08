const fs = require('fs');
const path = require('path');

const srcDir = path.join(__dirname, 'src');
const pagesDir = path.join(srcDir, 'pages');
const templatePath = path.join(srcDir, 'template.html');

// Define mapping of pages to output directories
const pageMapping = {
    // 1. Home
    'home.html': ['cuancerdas_home', 'cuancerdas_home_dark_mode'],
    // 2. Dashboard
    'dashboard.html': ['dashboard_portofolio', 'dashboard_portofolio_dark_mode'],
    // 3. Edukasi
    'edukasi_daftar.html': ['daftar_modul_edukasi', 'daftar_modul_edukasi_dark_mode'],
    'edukasi_detail.html': ['detail_modul_edukasi', 'detail_modul_edukasi_dark_mode'],
    // 4. Kuis
    'kuis_risiko.html': ['kuis_profil_risiko', 'kuis_profil_risiko_dark_mode'],
    'kuis_literasi.html': ['kuis_literasi_dasar_investasi'], // some might not have dark mode folder? User wants exactly as in folders.
    // 5. Investasi & Gamifikasi
    'rekomendasi.html': ['rekomendasi_investasi', 'rekomendasi_investasi_dark_mode'],
    'papan_peringkat.html': ['papan_peringkat_investasi'],
    'riwayat_transaksi.html': ['riwayat_transaksi_simulasi'],
    'penarikan_dana.html': ['penarikan_dana_simulasi'],
    'pencapaian.html': ['pencapaian_rewards', 'pencapaian_rewards_dark_mode'],
    // 6. Akun
    'pengaturan.html': ['pengaturan_akun', 'pengaturan_akun_dark_mode'],
    'pusat_bantuan.html': ['pusat_bantuan_cuancerdas'],
    
    // Other folders: bold_financial_clarity, cuancerdas_app_flow, cuancerdas_logo, shader
    // these might not be standard pages or might be images/shaders. We'll skip building HTML for them unless requested.
};

function build() {
    if (!fs.existsSync(templatePath)) {
        console.error('Template file not found!');
        return;
    }
    
    const templateHtml = fs.readFileSync(templatePath, 'utf8');
    
    // Ensure all dest folders exist
    Object.keys(pageMapping).forEach(srcFile => {
        const destFolders = pageMapping[srcFile];
        const srcFilePath = path.join(pagesDir, srcFile);
        
        // If the source page doesn't exist yet, create a placeholder
        if (!fs.existsSync(srcFilePath)) {
            console.log(`[INFO] Creating placeholder for ${srcFile}`);
            fs.writeFileSync(srcFilePath, `<!-- TODO: Implement ${srcFile} -->\n<div class="glass-card p-8 rounded-3xl text-center"><h1 class="text-3xl font-display font-bold">Placeholder for ${srcFile}</h1></div>`, 'utf8');
        }
        
        const content = fs.readFileSync(srcFilePath, 'utf8');
        
        // Parse Title (basic logic)
        let title = srcFile.replace('.html', '').replace('_', ' ');
        title = title.charAt(0).toUpperCase() + title.slice(1);
        
        destFolders.forEach(folderName => {
            const destFolderPath = path.join(__dirname, folderName);
            if (!fs.existsSync(destFolderPath)) {
                fs.mkdirSync(destFolderPath, { recursive: true });
            }
            
            const isDark = folderName.includes('dark_mode');
            
            let finalHtml = templateHtml
                .replace('{{CONTENT}}', content)
                .replace('{{TITLE}}', title)
                .replace('{{DARK_MODE_CLASS}}', isDark ? 'dark' : '');
                
            const outputFilePath = path.join(destFolderPath, 'code.html');
            fs.writeFileSync(outputFilePath, finalHtml, 'utf8');
            console.log(`[SUCCESS] Built ${folderName}/code.html`);
        });
    });
    console.log('Build completed!');
}

build();
