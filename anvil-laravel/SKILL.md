---
name: anvil-laravel
description: >-
  Engenharia Laravel estável atual no padrão clear, com Pint estrito e camadas de qualidade; use ao implementar
  ou revisar Laravel.
---

# Laravel clear

Usar Laravel estável atual em projetos novos. Aplicação integra o framework; código autoral segue o padrão clear:
contrato por interface, classe final, criação com regra em factory e tipagem estrita, sem abstração sem requisito.

## Leitura por demanda

- [quality.md](quality.md): contrato comum, regime do projeto, Pint, ferramentas e critério de entrega.
- [clear-design.md](clear-design.md): o que recebe interface, classes, criação, falhas, nomes e proporcionalidade.
- [feature-anatomy.md](feature-anatomy.md): escrita e autorização.
- [eloquent-and-data.md](eloquent-and-data.md): persistência e transações.
- [events-and-side-effects.md](events-and-side-effects.md): eventos e filas.
- [testing-and-quality.md](testing-and-quality.md): testes de contrato, integração e arquitetura.
- [assets/](assets): `pint.json`, `phpcs.xml`, `phpstan.neon`, `phpmd.xml` e `tests/Unit/ArchTest.php`.

Ler `quality.md` e `clear-design.md` antes de produzir ou revisar código.

## Regras Laravel clear

- Declarar o regime: projeto novo é estrito em todas as ferramentas; em andamento, arquivo tocado fica no padrão.
- Pint é o único formatter; `pint --test` reprova a entrega em projeto novo.
- PHP strict_types em todos os arquivos próprios, inclusive migrations, configuração e testes.
- Controller adapta transporte; Request valida; Policy autoriza; Action com interface coordena um caso de uso.
- Classe concreta é `final`; Action, serviço, gateway e factory com regra dependem e são consumidos por interface.
- Domínio puro não importa framework. Action, domínio e serviço não usam Facade, `app()` nem `env()`.
- DTO não depende de FormRequest. Mapper de transporte valida/refina entrada e constrói o DTO.
- Jobs recebem serviços no handle porque o construtor faz parte da serialização.
- Mensagens de usuário por chave de tradução com placeholders nomeados; nunca ramificar sobre texto traduzido.
- Sem partial mocks, mocks de Eloquent, mock de classe concreta ou request/auth globais dentro da Action.
- Nenhuma abstração sem requisito atual: Repository, Query class, evento, pipeline e builder só quando necessários.
