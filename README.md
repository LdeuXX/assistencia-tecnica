# Sistema de Assistência Técnica (Laravel)

Trabalho em grupo de Laravel. Sistema para controlar clientes, aparelhos (celulares, tablets, notebooks), serviços, técnicos e **ordens de serviço** de uma assistência técnica.

**Entrega: 01/12/2026**

**Tecnologias:** Laravel, MySQL, Eloquent, Blade e Bootstrap 5 (via CDN).

## Integrantes e responsabilidades

| Integrante | Responsabilidade | Branch |
|---|---|---|
| Eduardo | Base do projeto, layout, seeders e **CRUD de Clientes** (já pronto, serve de modelo) | `feature/clientes` |
| Cristiano | **CRUD de Aparelhos** | `feature/aparelhos` |
| Inacio | **CRUD de Serviços** e **CRUD de Técnicos** | `feature/servicos-tecnicos` |
| Vinícius | **Ordens de Serviço** (funcionalidade principal) | `feature/ordens-servico` |

## O que já vem pronto

- Migrations das 6 tabelas (com chaves estrangeiras)
- Os 5 Models com todos os relacionamentos
- Layout base (menu, mensagens de sucesso e erro) e página inicial
- Seeders com dados de exemplo
- CRUD de Clientes completo (controller + views): **leia o `ClienteController` antes de começar o seu**
- Um controller para cada integrante, com comentários TODO explicando o que fazer

## Banco de dados

```
clientes 1 ──< aparelhos
clientes 1 ──< ordens_servico >── 1 aparelhos
tecnicos 1 ──< ordens_servico
ordens_servico >──< servicos     (tabela pivô: itens_ordem_servico, com quantidade e preco_unitario)
```

A funcionalidade principal (Ordens de Serviço) usa várias tabelas relacionadas: `ordens_servico`, `clientes`, `aparelhos`, `tecnicos`, `itens_ordem_servico` e `servicos`.

## Como rodar o projeto

Pré-requisitos: PHP 8.2 ou mais novo, Composer, MySQL e Git.

```bash
git clone <URL-DO-REPOSITORIO>
cd <pasta-do-projeto>
composer install
cp .env.example .env
php artisan key:generate
```

No `.env`, configure o MySQL (o padrão do Laravel é SQLite, troque estas linhas):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=assistencia_tecnica
DB_USERNAME=root
DB_PASSWORD=
```

Crie o banco vazio `assistencia_tecnica` no MySQL e rode:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

Acesse http://127.0.0.1:8000

## Fluxo de trabalho no Git

1. `git pull origin master` antes de começar.
2. Crie a sua branch: `git checkout -b feature/aparelhos`
3. Trabalhe só nos seus arquivos (seu controller, suas views e a sua linha em `routes/web.php`).
4. Faça commits pequenos: `git add .` e `git commit -m "Aparelhos: lista e cadastro"`
5. Envie a branch: `git push origin feature/aparelhos`
6. No GitHub, abra um **Pull Request** para a `master`.
7. **Outra pessoa do grupo revisa e faz o merge** (ninguém aprova o próprio PR). Assim todo mundo lê o código dos outros.

Se mudarem as migrations ou os models, avise no grupo antes.

## Checklist de cada integrante

**Cristiano (Aparelhos)**
- [ ] `AparelhoController` completo (index, create, store, edit, update, destroy)
- [ ] Views `aparelhos/index` e `aparelhos/form`
- [ ] Select de cliente e de tipo no formulário, nome do cliente na lista
- [ ] Bloqueio ao excluir aparelho que tem ordens de serviço
- [ ] Descomentar a rota de aparelhos

**Inacio (Serviços e Técnicos)**
- [ ] `ServicoController` e `TecnicoController` completos
- [ ] Views `servicos/*` e `tecnicos/*`
- [ ] Preço formatado em reais na lista de serviços
- [ ] Bloqueio ao excluir registros que têm ordens de serviço
- [ ] Descomentar as rotas de serviços e técnicos

**Vinícius (Ordens de Serviço)**
- [ ] `OrdemServicoController` completo (index, create, store, show, edit, update, destroy)
- [ ] Views `ordens/index`, `ordens/form` e `ordens/show`
- [ ] Formulário com itens (serviço + quantidade) e gravação na tabela pivô
- [ ] Valor total da OS e status exibidos
- [ ] Aparelho conferido contra o cliente escolhido
- [ ] Descomentar a rota de ordens

**Eduardo (base e Clientes)**
- [ ] Repositório, esqueleto, migrations, models e seeders
- [ ] CRUD de Clientes
- [ ] Revisar os Pull Requests dos colegas e testar tudo junto no final

## Para a apresentação

O professor exige que todos entendam o sistema. Cada pessoa deve saber explicar:

- O fluxo de uma requisição: rota, controller, model, view
- O que são migration, model e relacionamento (hasMany, belongsTo, belongsToMany)
- Como funciona a validação (`$request->validate`) e as mensagens de erro no Blade
- Como funcionam `@csrf`, `@method('PUT')` e `old()` nos formulários
- Como a Ordem de Serviço junta várias tabelas
