---
name: anvil-application-builder
description: >-
  Engenharia de Application Builders com schema, compiler e UI gerada; use ao construir ou revisar geração declarativa.
---

# Application Builder sênior

Escopo: compiler de aplicações, schema versionado, runtime declarativo e extensões humanas.
O pacote é autossuficiente; não exige ADR externo, Forge UI ou outra skill para definir seus contratos.

## Leitura por demanda

- [quality.md](quality.md): regras e ferramentas.
- [architecture.md](architecture.md): IR, geração e ownership.
- [runtime.md](runtime.md): efeitos, forms, layout e acessibilidade.
- [testing.md](testing.md): contratos de geração e execução.

Ler `quality.md` antes de produzir ou revisar código.

## Regras do produto

- Schema descreve estrutura e referências permitidas; nunca transporta código executável arbitrário.
- Compiler valida, normaliza e gera deterministicamente. Escrita só publica artefato completo e validado.
- Código humano e gerado têm ownership explícito; regenerar não altera extensão humana.
- Backend decide autorização, preço e estado de negócio; frontend gerado implementa apresentação e UX.
- IR é independente de React, PHP e banco; targets são adapters com versões explícitas.
- UiEffects têm vocabulário fechado validado em runtime; desconhecido rejeita a resposta antes de aplicar efeitos.
- Extensões por ID resolvem somente handlers previamente registrados e tipados; não procurar função por nome arbitrário.
- Todo princípio necessário ao compiler/runtime está nos arquivos deste pacote.
