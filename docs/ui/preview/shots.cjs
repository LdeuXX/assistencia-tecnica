// node docs/ui/preview/shots.cjs <pasta-com-html> <pasta-saida>
const { chromium } = require('playwright');
const fs = require('fs'), path = require('path');
(async () => {
  const [dir, out] = process.argv.slice(2);
  fs.mkdirSync(out, { recursive: true });
  const b = await chromium.launch();
  for (const [nome, w, h] of [['d', 1440, 900], ['m', 390, 844]]) {
    const ctx = await b.newContext({ viewport: { width: w, height: h }, reducedMotion: 'reduce' });
    for (const f of fs.readdirSync(dir).filter(x => x.endsWith('.html'))) {
      const p = await ctx.newPage(); const erros = [];
      p.on('console', m => m.type() === 'error' && !/CORS|ERR_FAILED/.test(m.text()) && erros.push(m.text()));
      p.on('pageerror', e => erros.push(String(e)));
      await p.goto('file://' + path.resolve(dir, f)); await p.waitForTimeout(300);
      const over = await p.evaluate(() => document.documentElement.scrollWidth - innerWidth);
      await p.screenshot({ path: path.join(out, f.replace('.html', `-${nome}.png`)), fullPage: true });
      console.log(nome, f, over > 0 ? `OVERFLOW ${over}px` : 'ok', erros.join(' | '));
      await p.close();
    }
    await ctx.close();
  }
  await b.close();
})();
