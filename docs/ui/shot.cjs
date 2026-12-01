// Capturas das páginas da prova visual (usa o Chromium/Playwright do ambiente de desenvolvimento do Claude).
// Uso: node docs/ui/shot.cjs <pasta-de-saida> [escala]
const { chromium } = require('playwright');
const path = require('path');
const fs = require('fs');

const out = process.argv[2] || 'shots';
const scale = Number(process.argv[3] || 1);
const pages = ['home', 'lista-aparelhos', 'form-aparelho'];
const views = [
    { nome: 'desktop', width: 1440, height: 900 },
    { nome: 'mobile', width: 390, height: 844 },
];

(async () => {
    fs.mkdirSync(out, { recursive: true });
    const browser = await chromium.launch();
    for (const v of views) {
        const ctx = await browser.newContext({
            viewport: { width: v.width, height: v.height },
            deviceScaleFactor: scale,
            reducedMotion: 'reduce', // mostra o estado final dos LEDs
        });
        const page = await ctx.newPage();
        const erros = [];
        page.on('console', m => { if (m.type() === 'error') erros.push(m.text()); });
        page.on('requestfailed', r => erros.push('falhou: ' + r.url()));
        for (const nome of pages) {
            const file = path.resolve(__dirname, 'prova', nome + '.html');
            await page.goto('file://' + file);
            await page.evaluate(() => document.fonts.ready);
            await page.screenshot({ path: path.join(out, `${nome}-${v.nome}.png`), fullPage: true });
        }
        // largura real do documento: detecta rolagem horizontal indevida
        const sobra = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
        console.log(`${v.nome}: sobra horizontal = ${sobra}px; erros: ${erros.length ? erros.join(' | ') : 'nenhum'}`);
        await ctx.close();
    }
    await browser.close();
})();
