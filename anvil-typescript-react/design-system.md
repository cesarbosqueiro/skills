# Componentes e design system

Usar o design system existente do projeto. Criar tokens/componentes compartilhados só quando houver reutilização real.
Nenhuma fonte, paleta ou marca é herdada de outro produto por esta skill.
Cores, espaçamento e tipografia de componentes reutilizáveis usam tokens semânticos do tema.
Variações são props tipadas ou composição; evitar booleanos contraditórios e APIs que permitam estados impossíveis.

## Contrato visual

Componente interativo suporta teclado, focus-visible, nome acessível e estados aplicáveis de loading/disabled/error.
Preferir elementos HTML nativos. ARIA complementa a semântica, não corrige interação ausente.
Dialog gerencia foco inicial, contenção quando modal, Escape e retorno de foco ao elemento que o abriu.
Erro de formulário associa mensagem ao campo e oferece foco ou resumo adequado; updates relevantes são anunciados.
Não esconder foco, depender só de cor ou bloquear zoom. Alvo WCAG 2.2 AA, validado no contexto real de uso.

## Internacionalização

UI autoral usa chaves estáveis com placeholders nomeados; tradução pode ser resolvida no container.
Componentes de apresentação podem receber texto já traduzido, sem acoplar toda biblioteca a um tradutor global.
Conteúdo digitado por usuário é dado, não chave de tradução nem HTML.
Formatar número, dinheiro e data por locale; decidir fuso e escala explicitamente.
Testar textos longos e RTL quando suportados pelo produto.

## Fonte

- [WCAG 2.2](https://www.w3.org/TR/WCAG22/).
