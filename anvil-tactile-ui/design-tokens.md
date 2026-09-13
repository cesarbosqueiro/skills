# Sistema de tokens (princípios universais)

Este documento descreve como qualquer projeto define seu sistema de tokens, independentemente da estética
adotada; os valores concretos da linguagem Tech Tactile ficam em [visual-language.md](visual-language.md).

Nenhum valor visual recorrente — cor, espaçamento, raio, sombra, duração — fica escrito diretamente em um
componente. Todo valor visual nasce token; um componente lê tokens, nunca hex, `px` cru ou `ms` cru fora do
arquivo de tokens. `className="bg-[#111315]"` repetido em componentes é defeito de arquitetura, não estilo, e
aparece dezenas de vezes quando ninguém percebe a duplicação a tempo.

## Camadas de token

1. **Primitivo**: a escala bruta (`--gray-950`, `--orange-400`, `--space-4`). Não é consumido por componente
   diretamente; existe só para compor a camada semântica.
2. **Semântico**: o significado no sistema (`--color-background`, `--color-surface-2`, `--color-text-secondary`,
   `--color-accent`, `--color-danger`). É o que um componente de UI referencia.
3. **Componente**: quando um componente precisa de um valor que nenhum token semântico expressa (o glow
   específico de um controle tátil, por exemplo), definir um token de componente que referencia a camada
   semântica (`--button-primary-shadow: 0 10px 30px color-mix(in srgb, var(--color-accent) 18%, transparent)`),
   nunca um valor solto sem origem rastreável.

## Categorias obrigatórias

Cor, superfície/elevação, tipografia (família, escala, peso, tracking), espaçamento, raio, sombra, borda, motion
(duração/easing), z-index, breakpoint, tamanho mínimo de alvo interativo. Um sistema novo sem uma dessas
categorias declarada é sistema incompleto; a ausência força um valor mágico no primeiro componente que precisar
dela, e esse valor se espalha antes que alguém volte para formalizar o token.

## Definição por projeto

O design system existente do projeto prevalece sobre qualquer token novo; criar token só quando o valor for
reutilizável e não expressável por um token já existente. Em projeto novo sem sistema herdado, instanciar a
camada semântica com os valores de [visual-language.md](visual-language.md) — a linguagem Tech Tactile é o
default deste catálogo, não uma sugestão entre várias. Mapear tokens para variáveis CSS (`:root`) e para o tema
do framework de utilitários (`@theme` no Tailwind CSS 4); não duplicar a mesma escala nos dois lugares com
valores divergentes — um dos dois vira a fonte da verdade e o outro apenas referencia.

## Nomenclatura e tema

Nome de token descreve papel, não aparência: `--color-danger`, nunca `--color-red`; a cor de perigo pode mudar
de tom sem que o nome do token minta sobre o que ele representa. Dark e light são temas do mesmo conjunto
semântico quando o produto suporta os dois — trocam-se os valores por trás do mesmo nome, o componente não muda.
A linguagem Tech Tactile é dark-first; um tema claro para o mesmo produto exige ADR próprio antes de ser tratado
como suportado, porque contraste, elevação e accent precisam ser recalculados, não invertidos automaticamente.
`color-mix()` e `@property` são aceitáveis para variação calculada (glow, hover, opacidade) a partir de um token
semântico existente; eles não introduzem uma cor nova fora da paleta declarada.

## Anti-padrões de token

Não criar um token por tela (`--dashboard-card-bg`) quando o token semântico (`--color-surface-1`) já resolve.
Não versionar dois arquivos de tokens divergentes (um em CSS, outro só na configuração do Tailwind) sem que um
gere o outro. Não deixar um componente sobrescrever um token global via `style` inline para um caso pontual; se o
caso é legítimo, ele vira variante ou token de componente documentado.

## Fontes

- [Tailwind CSS v4 — tema com `@theme`](https://tailwindcss.com/blog/tailwindcss-v4).
- [MDN — `color-mix()`](https://developer.mozilla.org/en-US/docs/Web/CSS/color_value/color-mix).
- [MDN — `@property`](https://developer.mozilla.org/en-US/docs/Web/CSS/@property).
