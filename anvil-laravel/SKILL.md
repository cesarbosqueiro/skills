---
name: anvil-laravel
description: >-
  Engenharia Laravel estável atual para aplicações, endpoints, jobs e domínio; use ao implementar ou revisar Laravel.
---

# Laravel sênior

Usar Laravel estável atual em projetos novos. Aplicação integra o framework; domínio puro mantém contratos próprios.

## Leitura por demanda

- [quality.md](quality.md): versões, Pint, Larastan e limites.
- [feature-anatomy.md](feature-anatomy.md): escrita e autorização.
- [eloquent-and-data.md](eloquent-and-data.md): persistência e transações.
- [events-and-side-effects.md](events-and-side-effects.md): eventos e filas.
- [testing-and-quality.md](testing-and-quality.md): testes de contrato e integração.

Ler `quality.md` antes de produzir ou revisar código.

## Regras Laravel

- PHP strict_types em todos os arquivos próprios, inclusive migrations, configuração e testes.
- Controller adapta transporte; Request valida; Policy decide autorização; Action coordena um caso de uso.
- Domínio puro não importa framework. Action integrada pode usar Eloquent e DB; não chamá-la de domínio puro.
- DTO não depende de FormRequest. Mapper de transporte valida/refina entrada e constrói o DTO.
- Final por padrão; readonly onde estado e herança permitirem. Model mutável não vira snapshot por estar em readonly.
- Dependências explícitas; jobs recebem serviços no handle porque construtor faz parte da serialização.
- Nomes exigidos pelo framework permanecem; métodos próprios descrevem o caso de uso sem handle genérico.
- Mensagens de usuário por chave de tradução com placeholders nomeados; nunca ramificar sobre texto traduzido.
- Sem partial mocks, mocks de Eloquent, request/auth globais dentro da Action ou env fora de config.
- Não criar Repository, Query class ou evento para toda operação; usar quando encapsular necessidade real.
