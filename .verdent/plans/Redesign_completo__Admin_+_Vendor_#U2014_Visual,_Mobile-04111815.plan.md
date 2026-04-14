# Redesign Completo — Admin, Vendor e Mobile

## Objetivo
Corrigir o design feio/quebrado no painel admin e vendor, garantir responsividade real no mobile e eliminar o comportamento de "subir para o topo" ao clicar em ações.

---

## Problemas identificados

| # | Problema | Localização |
|---|---|---|
| 1 | Hero do admin com card branco aninhado dentro do gradiente escuro | `admin/index.php` |
| 2 | Topbar com pill inútil "Status premium mobile-first" | `partials/topbar.php` |
| 3 | Topbar muito pesada e confusa no mobile | `partials/topbar.php` |
| 4 | Dashboard hero com texto longo e genérico | `vendor/dashboard.php` |
| 5 | KPIs muito apertados no mobile | CSS + views |
| 6 | Scroll sobe ao topo após qualquer ação POST | `assets/js/app.js` |
| 7 | Bottom nav cortado / pouco legível no mobile | CSS |
| 8 | Cards com sombra e bordas duplicadas (`.service-item--premium` dentro de `.card`) | CSS |
| 9 | Formulários de venda e ação sem separação visual | `products.php`, `agenda.php` |
| 10 | Admin tabela sem min-width no mobile (quebra feia) | CSS |

---

## Plano de Implementação

### Passo 1 — `assets/js/app.js` · Correção do scroll-to-top
Adicionar **scroll restoration** para formulários POST:
- Antes de qualquer `submit` em formulário `method="post"`, salvar `window.scrollY` no `sessionStorage`
- No `DOMContentLoaded`, restaurar scroll se existir valor salvo
- Resultado: ao executar "Confirmar/Completar/Cancelar/Vender" a página volta exatamente onde o usuário estava

---

### Passo 2 — `partials/topbar.php` · Simplificação
- **Remover** o pill "Status premium mobile-first" (placeholder sem utilidade)
- **Simplificar** `topbar-meta-row`: mostrar apenas o slug público (e o aviso de plano vencendo se aplicável)
- **Mobile**: manter apenas logo + nome do negócio + hambúrguer no topo; pill do slug fica oculto em telas < 600px
- Tornar topbar **mais compacta** (menos padding, visual mais limpo)

---

### Passo 3 — `admin/index.php` · Hero limpo
- **Remover** o `.brand-lockup` (card branco com logo) de dentro do hero escuro
- Substituir por: logo pequeno inline (sem card) + título + subtítulo + botão Sair alinhado à direita
- Resultado: hero flat, limpo, sem card aninhado

---

### Passo 4 — `vendor/dashboard.php` · Hero mais direto
- Encurtar o texto do hero (era muito verboso)
- Adicionar o **nome do negócio** como destaque h1
- Manter ações (agenda, perfil, copiar link)

---

### Passo 5 — `assets/css/app.css` · Refatoração de design

#### 5a. Topbar
```
.topbar--premium {
  padding: 10px 14px;          /* menos altura */
  border-radius: 18px;
  margin-bottom: 16px;
}
.topbar-copy strong { font-size: 0.95rem; }
```

#### 5b. KPI Cards (mobile)
- No mobile (< 480px): `grid-template-columns: repeat(2, 1fr)` sempre
- Valor em fonte maior com menos label acima
- Remove a `span.muted` nas KPIs (ocupa muito espaço no mobile)

#### 5c. Cards aninhados
- `.service-item--premium`, `.product-item--premium`, `.client-item--premium` dentro de `.card.card--section` não devem ter `box-shadow` — apenas `border` e `border-radius` menores
- Resultado: sem "cartão dentro de cartão" com dupla sombra

#### 5d. Bottom nav
- Aumentar área de toque: `min-height: 48px`
- Label sempre visível (não cortar em mobile pequeno)
- Ícone + label com espaçamento correto
- Melhor estado ativo: background sólido com cor da marca

#### 5e. Admin table (mobile)
- Coluna "Ações" com formulários colocados em `<details>` colapsável no mobile
- Ou: tabela com scroll horizontal + `min-width` por coluna corretamente definido

#### 5f. Formulários
- `form-grid--sale` (venda inline de produto): padding e borda mais suave
- Botões de ação da agenda: tamanho fixo `min-width: 90px` para não variar visualmente

#### 5g. Hero section
- `.hero--dashboard`: padding reduzido no mobile
- Botões do hero: empilhados no mobile (`flex-direction: column` < 480px)

#### 5h. Geral
- `h2` dentro de `.card--section`: `font-size: clamp(1rem, 1.5vw + 0.6rem, 1.4rem)`
- `.section-kicker`: remover `text-transform: uppercase` nas telas pequenas (melhora legibilidade)
- `.page-title`: `font-size: clamp(1.2rem, 2vw + 0.8rem, 1.85rem)`

---

### Passo 6 — `partials/bottom-nav.php` · Revisão dos ícones e labels
- Garantir que todos os 6 itens têm label visível
- Padding interno ajustado para iOS safe-area

---

## Arquivos modificados

| Arquivo | Tipo de mudança |
|---|---|
| `assets/js/app.js` | + scroll restoration (sessionStorage) |
| `app/Views/partials/topbar.php` | Remover pill inútil, simplificar layout |
| `app/Views/admin/index.php` | Remover brand-lockup do hero |
| `app/Views/vendor/dashboard.php` | Hero mais direto |
| `assets/css/app.css` | ~80 linhas de ajustes de design e responsividade |

---

## Verificação (DoD)

| Item | Check |
|---|---|
| Clicar "Confirmar" na agenda não sobe para o topo | scroll restoration JS |
| Admin hero sem card branco aninhado | visual |
| Topbar sem pill "Status premium mobile-first" | visual |
| KPIs em 2 colunas no mobile | CSS |
| Bottom nav legível em iPhone SE (375px) | CSS |
| Cards sem sombra dupla (item dentro de card) | CSS |
| Admin table rolável horizontalmente no mobile | CSS |
