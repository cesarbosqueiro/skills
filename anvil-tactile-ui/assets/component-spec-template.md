# Especificação de componente

Modelo documental; preencher com decisões reais antes de considerar o componente pronto.

- Nome do componente e camada (primitive, composite, domain ou layout):
- Propósito e responsabilidade única:
- ADRs relacionados:

## Propriedades

| Prop | Tipo | Obrigatória | Default | Descrição |
| --- | --- | --- | --- | --- |

## Variantes

Variante, quando usar, diferença visual/comportamental em relação às demais.

## Estados

| Estado aplicável | Gatilho | Aparência/comportamento | Anúncio a leitor de tela |
| --- | --- | --- | --- |

Cobrir apenas os estados realmente possíveis para este componente: `default`, `hover`, `active`,
`focus-visible`, `disabled`, `loading`, `selected`, `error` e, quando aplicável, `empty`, `success`, `offline`,
`readonly`.

## Acessibilidade

Papel semântico, nome acessível, ordem de foco, comportamento de teclado, comportamento de leitor de tela,
contraste medido.

## Comportamento responsivo

Comportamento em cada faixa relevante de largura; o que muda, o que se esconde e a alternativa oferecida.

## Exemplos de uso

Trecho de composição real do componente nos casos de uso previstos, sem dado fictício de um produto específico
apresentado como real.

## Stories e testes

Lista de stories no Storybook e testes (Vitest/Testing Library/Playwright) que cobrem este componente, conforme
[testing.md](../testing.md).

## Evidência e pendências

Verificações feitas, limitações conhecidas, responsável e decisão pendente.
