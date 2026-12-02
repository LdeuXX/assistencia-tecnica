# Reformulação de UI: Bancada

Documento de andamento. Quem retomar o trabalho (pessoa ou outro chat) lê este arquivo primeiro.

- **Branch:** `ui-redesign` (PR aberto para a `master`; a `master` é a entrega segura, marcada como `entrega-v1` quando o grupo criar a tag)
- **Escopo:** só views Blade e CSS. Controllers, models e migrations não mudam.
- **Nome do sistema:** Bancada. **Tema:** só escuro.
- **Referência:** estilo do framer.com (fundo escuro, título grande e apertado, cartões com borda fina, blocos "bento", navegação flutuante). Inspiração, sem copiar marca, textos ou imagens.

## Direção visual

| Item | Decisão |
|---|---|
| Cores | Bancada `#0B0C10`, Chassi `#13151B`, Placa `#1B1E27`, Fio `rgba(255,255,255,.08)`, texto `#F3F4F7`, cinza `#8C93A3`, acento Sinal `#4C7DFF` |
| Status (LEDs) | Aberta `#6EA8FF`, Em andamento `#FFB84D`, Concluída `#3DDC97`, Cancelada `#7A8294` |
| Tipografia | Bricolage Grotesque (títulos), Onest (texto), JetBrains Mono (IMEI, nº da OS) |
| Forma | Cartões 20px, campos 12px, botões e chips em pílula |
| Botão principal | Branco com texto escuro. O azul só aparece em foco, links e anéis |
| Destaque | A etiqueta da OS (`.ticket`) com LEDs de status. O resto fica discreto |
| Movimento | Um momento só: os LEDs da etiqueta acendem ao carregar. Respeita `prefers-reduced-motion` |

## Decisões técnicas

- Sem build: CSS puro em `public/css/bancada.css`. Ninguém precisa de Node.
- Bootstrap 5.3.3 fica por baixo (grade, utilitários, validação), em `public/vendor/bootstrap/`, com `data-bs-theme="dark"`. As classes de Bootstrap já usadas nas views continuam funcionando; o CSS as sobrescreve com tokens.
- Fontes hospedadas no projeto (`public/fonts/`, licença OFL, só subconjunto latin). Nada de CDN.
- Prova visual estática em `docs/ui/prova/*.html`, usando o mesmo CSS e o mesmo HTML que vai virar Blade.

## Cuidados aprendidos

- Não escopar estilo por tag dentro de um bloco (`.hero p`): pegou o parágrafo da etiqueta. Use classe própria (`.hero__lead`).
- A classe `border-0` do Bootstrap é `!important` e apaga as divisórias de `.bn-group`. Use as classes do `bancada.css`.
- Em `fieldset.bn-group`, a regra `:first-of-type` deixa um `@csrf` antes não atrapalhar.
- O menu no celular rola na horizontal (com máscara na ponta). Menu hambúrguer fica para a Parte 6.

## Partes

- [x] **0. Prova visual:** tokens, `bancada.css`, mocks de Home, lista e formulário (desktop e celular)
- [x] **1. Fundação:** `layouts/app.blade.php` com `bancada.css`, Bootstrap local, nav flutuante, alertas, skip link. Todas as telas mudam de cara (verificado com as views reais, 12 telas, 1440 e 390, sem overflow)
- [x] **2. Home:** hero com a etiqueta da última OS (clicável, 3 estados: em curso, concluída, cancelada, e vazio), bloco de ordens por status, resumo, últimas 4 ordens. A rota `/` ganhou 2 consultas (contagem por status e últimas 4 com relações)
- [x] **3. Listas:** Clientes, Aparelhos, Serviços, Técnicos com os componentes `<x-ui.cabecalho>`, `<x-ui.busca>` e `<x-ui.vazio>` (`resources/views/components/ui/`), estado vazio e "nada encontrado", botão Limpar, e no celular cada linha vira cartão (`.table-stack` + `data-label`). Ordens (Parte 5) usa o mesmo padrão
- [x] **4. Formulários:** 4 formulários em seções `.bn-group`, componente `<x-ui.campo>` (rótulo, valor com old(), erro e ajuda ligados por aria), tipo do aparelho em controle segmentado (`.seg`) vindo de `Aparelho::TIPOS`, botões "Cadastrar X" / "Salvar alterações". Nomes dos campos e validação não mudam
- [x] **5. Ordens de Serviço:** lista com filtro por status (pílulas que apontam para `?status=`), chips LED (`<x-ui.status>`), ficha em formato de etiqueta (`.ticket` + cartões laterais), formulário em seções com total estimado ao vivo (`data-preco` nas opções). Bloco de compatibilidade `.badge` removido do CSS
- [x] **6. Acabamento:** menu hambúrguer no celular (só com JS), favicon SVG, theme-color, README, checagem em 360/768/1280 sem overflow e com axe-core sem violações (telas da prévia)

## Como pré-visualizar

```bash
node docs/ui/shot.cjs <pasta-de-saida> [escala]
```

Usa o Playwright (Chromium) do ambiente do Claude. Gera capturas de desktop (1440) e celular (390) das páginas em `docs/ui/prova/`. A pasta `docs/ui/` e este arquivo podem ser apagados antes da entrega final.

### Prévia das views reais (sem Laravel instalado)

```bash
git clone --depth 1 https://github.com/laravel/framework.git fw
for r in container simple-cache log; do git clone --depth 1 https://github.com/php-fig/$r.git $r; done   # na mesma pasta de fw
FW=<pasta>/fw/src/Illuminate php docs/ui/preview/render.php <saida-html>
node docs/ui/preview/shots.cjs <saida-html> <saida-png>
```

`render.php` compila os Blade de `resources/views` com o compilador do próprio framework e dados fictícios. Se uma view nova usar outro helper (`route`, `old`, `method_field`...), acrescente o stub no arquivo.

## Como retomar em um chat novo

1. Ler este arquivo e `public/css/bancada.css`.
2. Conferir o que já está commitado: `git log --oneline ui-redesign`.
3. Fazer a próxima parte da lista, commitar e marcar aqui.
