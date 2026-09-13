# Checklist de revisão de design e engenharia

Nenhuma tela é considerada pronta sem passar por este checklist; item sem resposta é pendência registrada, não
aprovação silenciosa. Ver critério de entrega em [quality.md](quality.md).

## Framework de decisão (perguntar antes de implementar)

- Isso é conteúdo ou controle interativo?
- Isso pertence à camada primitive, composite, domain ou layout? (ver [architecture.md](architecture.md))
- É reutilizável em mais de um lugar, ou é legitimamente específico desta tela?
- Precisa de estado próprio? Esse estado é remoto, de formulário ou de apresentação?
- Precisa ser Client Component, ou a fronteira server/client pode ficar mais próxima da folha da árvore?
- Qual é a hierarquia visual desta tela? Qual é a única ação primária?
- O que acontece no loading? No erro? Sem dado nenhum? Com resultado vazio por filtro?
- Como isso funciona só de teclado, do início ao fim?
- Como isso se comporta na largura mínima suportada?

## Hierarquia e composição

- Existe hierarquia visual clara e uma única ação primária óbvia por tela?
- Elementos clicáveis parecem clicáveis antes do hover?
- Há excesso de cards, bordas, sombras ou uso de accent fora da proporção alvo (~5%)?
- Há informação repetida sem necessidade entre painéis da mesma tela?
- Componentes existentes foram reutilizados, ou algo foi duplicado sob outro nome?
- Alguma abstração acumulou dezenas de props booleanas em vez de composição?

## Estados

- Loading, vazio, erro e sucesso existem para todo dado assíncrono aplicável?
- Resultado vazio por filtro é distinto de ausência real de dado?
- Toda ação dá feedback imediato, mesmo antes da resposta do servidor?
- Atualização otimista (quando existe) declara rollback e reconciliação?
- Ação destrutiva declara consequência, tem recuperação quando possível e confirmação proporcional ao risco?

## Motion e interação

- Motion explica um estado real, ou é decoração sem função?
- `prefers-reduced-motion` é respeitado em toda animação?
- Existe algum elemento com motion ambiente contínuo além dos ~10% previstos (todos os cards flutuando, glow
  em tudo, background sempre em movimento)?

## Acessibilidade e responsividade

- Teclado funciona do início ao fim, incluindo modais, drawers e command palette?
- Contraste foi medido, não estimado visualmente?
- Cor é o único portador de algum status? Se sim, corrigir antes de prosseguir.
- Mobile e larguras estreitas funcionam sem perda de função, só com reorganização?
- Ícone isolado clicável tem nome acessível?

## Identidade visual

- A tela usa os tokens de [design-tokens.md](design-tokens.md)/[visual-language.md](visual-language.md), ou tem
  valor visual solto (`#hex`, `px` cru) espalhado pelo código?
- A interface parece um produto único e coerente, ou uma coleção de componentes montados sem critério?
- A tela parece template genérico de Material UI/SaaS, ou tem a personalidade Tech Tactile descrita em
  [visual-language.md](visual-language.md)?
- Algum anti-padrão listado em [visual-language.md](visual-language.md) está presente?

## Documentação e testes

- O componente novo tem spec ([assets/component-spec-template.md](assets/component-spec-template.md)), story e
  teste, conforme [testing.md](testing.md)?
- Decisão relevante de arquitetura, stack ou interação está registrada em ADR
  ([assets/adr-template.md](assets/adr-template.md))?
