## Contrato de engenharia

Estas regras são locais e completas: nenhuma outra skill precisa ser carregada.
Instruções explícitas do usuário delimitam o trabalho; não instalar esta skill em agentes.
Dentro deste pacote, regras normativas prevalecem sobre exemplos. Conflito é defeito a corrigir.
Preservar requisitos existentes; justificar decisões na descrição da mudança ou em documento externo ao código.

- Máximo de 120 caracteres por linha, contando indentação; tabulação ocupa quatro colunas.
- Arquivos de código próprios: até 300 linhas físicas, incluindo linhas vazias e docblocks.
- Classes: até 200 linhas físicas; funções, métodos e closures: até 40, incluindo assinatura e corpo.
- Até quatro parâmetros próprios, profundidade de controle até três e complexidade ciclomática até oito.
- Assinaturas impostas por API externa mantêm o contrato; extrair a implementação para unidades pequenas.
- Dividir por responsabilidade e contrato. Nunca fragmentar uma operação em helpers sem significado só para passar lint.
- Nomes descrevem conceito e ação: `invoiceTotal`, `taxAmount`, `calculateInvoiceTotal`.
- Proibir identificadores de uma letra e abreviações próprias, inclusive loops, receivers e parâmetros genéricos.
- Proibir nomes vagos como `data`, `result`, `temp`, `utils`, `helper` e métodos próprios `handle/process/execute`.
- Nomes impostos pela linguagem ou por contrato externo são preservados; variáveis locais continuam declarativas.
- Nenhum comentário explicativo, comentário inline, código comentado ou marcador de tarefa no código produzido.
- Somente docblocks necessários para tipos não expressáveis ou contrato público não expresso pela assinatura.
- Docblock não é lugar para narrar implementação, justificar supressão ou repetir nomes e tipos óbvios.
- Não inserir supressões inline. Corrigir código, configuração ou modelagem de dependência sem ocultar defeitos.
- Não escrever código incompleto. Fragmento documental deve declarar seu escopo; exemplo executável deve executar.
- Dependências de terceiros não são reformatadas. Arquivos gerados devem ter origem e exclusão explícitas no build.
- Código gerado executável também respeita nomenclatura, ausência de comentários e 120 colunas no gerador.
- Lockfiles e artefatos opacos não são código autoral sujeito a tamanho de classe/função.

## Decisão antes da implementação

1. Identificar contrato observável, entradas, invariantes, efeitos, falhas e compatibilidade exigida.
2. Começar pela função ou classe coesa mais simples que resolve o caso.
3. Criar interface quando houver fronteira de IO, variação real ou contrato consumido independentemente.
4. Aplicar Strategy para algoritmos substituíveis; Adapter para fronteiras incompatíveis; Factory para criação válida.
5. Usar Repository, Builder, eventos, pipeline ou hierarquia somente quando o requisito precisar da capacidade.
6. Invariantes ficam explícitos em estrutura; configuração representa variação real. Não prever extensões hipotéticas.
7. Separar domínio, aplicação e adapters por dependência, sem impor a mesma árvore de pastas a todos os projetos.
8. Função pura pode depender de tipos concretos estáveis. Injeção não exige interface para cada objeto.

## Contratos operacionais quando aplicáveis

- Entrada: diferenciar ausente, nulo, vazio e inválido; validar antes de converter; limitar tamanho e profundidade.
- Erro: distinguir decisão de negócio, ausência normal, conflito, falha transitória e bug de programação.
- Preservar causa para diagnóstico; código público estável e mensagem traduzível sem segredo ou detalhe interno.
- Tempo, aleatoriedade e IO entram por dependências controláveis quando afetam o contrato testado.
- Todo recurso possui dono, duração e caminho de liberação, inclusive em erro ou cancelamento.
- IO tem timeout; repetição só para falha transitória e operação idempotente, com limite e backoff com jitter.
- Não duplicar retries em camadas sem orçamento total. Cancelamento não vira sucesso silencioso.
- Escrita declara atomicidade; efeito externo obrigatório exige estratégia de entrega e deduplicação explícitas.
- Tenant e identidade vêm de contexto confiável, propagados também em tarefas e chaves de cache.
- Logs estruturados na borda, correlação e causa; nunca segredo, payload integral ou métricas de cardinalidade
  ilimitada.
- Dinheiro usa unidade monetária e escala explícitas; datas distinguem instante, data civil e fuso de apresentação.
- Mudança de API inclui nomes públicos, semântica de erro, serialização e política de compatibilidade.

## Critério de entrega

Executar formatter em modo de checagem, lint, análise e testes do contrato na plataforma declarada.
Verificar também tamanho de arquivo/classe/função e nomenclatura; formatter não comprova esses limites.
Teste cobre sucesso, rejeição, falha e efeitos que não podem ocorrer. Testar IO real em suíte própria quando necessário.
Fakes implementam contratos reais; contratos críticos são exercitados também no adapter concreto.
Ferramenta ausente, teste não executado ou etapa pulada é resultado não verificado, nunca aprovação.

## Forma da resposta

O leitor tem pouco tempo e memória de trabalho curta. Respostas, relatórios e descrições de mudança seguem estas regras:

- Primeira linha: o que mudou ou a conclusão. Segunda: a próxima ação concreta, executável em poucos minutos.
- Português do Brasil, frases curtas, uma ideia por item; nenhuma frase de abertura, recapitulação ou fechamento.
- Trabalho com mais de um passo vira lista numerada; cada passo é uma ação limitada, sem "e depois" encadeado.
- Retomar o estado em toda resposta: etapa atual de N, o que terminou e o que vem a seguir.
- Mostrar o que passou a funcionar com algo verificável: comando, rota, teste ou `arquivo:linha`.
- Listas de até cinco itens; mais itens são agrupados, com os mais relevantes primeiro.
- Estimativa de esforço em unidade concreta (minutos, horas, dias), nunca "um pouco de trabalho".
- Erro descrito por causa, local e correção, sem adjetivo. Status visível: ✅ feito, ❌ falhou, ⬜ falta fazer.
- Assunto paralelo encontrado no caminho fica para o fim, como pergunta separada.

## Decisões e ferramentas

Projeto novo começa com brief, glossário e ADRs antes da implementação dependente.
Toda decisão de arquitetura, stack, dados, segurança, interação ou operação tem ADR, inclusive defaults adotados.
Decisões relacionadas podem compartilhar um ADR; não criar um ADR por variável ou repetir documentação de API.
Cada ADR registra contexto, alternativas, escolha, consequências, responsável, evidência e verificação.
Estado proposto não significa aceito. Registrar aceitação real ou a delegação explícita que autorizou a decisão.
Não reabrir decisão já autorizada sem informação nova; alterar decisão aceita por ADR substituto preservando histórico.
Se o projeto existente usa outro formato, manter o local e os identificadores, preenchendo o mesmo conteúdo.
Sem decisão bloqueadora resolvida, avançar apenas pesquisa e documentação que não dependam dela.

TypeScript em modo strict, noUncheckedIndexedAccess e exactOptionalPropertyTypes; nada de any ou casts para silenciar
erros.
Inferência segura é tipagem: não exigir anotações redundantes. Fronteiras públicas têm contratos explícitos.
Entrada externa começa unknown e só é consumida após schema runtime, inclusive respostas, env, rotas e armazenamento.
Sem CSS puro para construir telas: usar sistema de utilitários/componentes e tokens semânticos.
CSS de entrada do framework e definição de tokens são integração; não criar seletores avulsos por tela.
Estilo dinâmico imposto por API nativa usa adapter tipado com tokens, sem valores visuais espalhados.
Banco de aplicação usa ORM tipado e migrations versionadas. Não acessar banco remoto diretamente do browser/mobile.
SQL gerado pelo ORM é artefato legítimo. Escape hatch parametrizado exige ADR e teste de integração.
Não introduzir banco só para satisfazer uma regra; documentar ausência de persistência quando aplicável.

Selecionar últimas releases estáveis mantidas e mutuamente compatíveis, verificadas em documentação e registry oficiais.
Dist-tag latest não prova estabilidade: rejeitar versão com alpha, beta, rc, canary ou preview.
Fixar toolchain, package manager e lockfile; registrar data, versões, engines e peers na decisão de stack.
Não usar --force, --legacy-peer-deps, overrides ou supressões para esconder incompatibilidade.
Preferir ecossistemas consolidados com documentação, manutenção e integração verificáveis; não inventar ranking de
mercado.
Adicionar dependência apenas para necessidade presente; evitar duas ferramentas responsáveis pelo mesmo estado/contrato.

Modelo local: [assets/adr-template.md](assets/adr-template.md). Copiar para docs/adr/NNNN-decisao.md no projeto-alvo.

## Perfil Expo e comandos

Consulta de 2026-09-09: Expo 57.0.21; SDK 57 documenta React Native 0.86 e React 19.2.3.
Revalidar a matriz oficial; não atualizar React isoladamente para a release web mais nova.
Instalar módulos nativos com expo install. Node LTS precisa atender Expo, ESLint e ferramentas efetivamente resolvidas.
NativeWind 4.2.6 é a stable consultada; o guia v4 usa Tailwind 3.4. NativeWind v5 ainda é pré-release.
Não misturar configuração Tailwind 4/v5 com NativeWind 4. Validar o par escolhido com o SDK em build nativo.
Se o par não funcionar, registrar bloqueio e escolher sistema de componentes mantido compatível por ADR.
Não declarar essa combinação testada apenas porque o peer dependency aceita a versão.

Copiar [assets/tsconfig.json](assets/tsconfig.json) para a raiz e ajustar includes ao layout real.
Usar expo/tsconfig.base com strict, noUncheckedIndexedAccess, exactOptionalPropertyTypes e noEmit.
Preservar geração de tipos de rotas e declaração de NativeWind; preferir imports em .d.ts a comentários triple-slash
autorais.
[assets/eslint.config.mjs](assets/eslint.config.mjs) é base independente: copiar à raiz e instalar seus imports.
Adicionar regras de plataforma compatíveis sem substituir as regras tipadas/estruturais; validar configuração efetiva.
Instalar ESLint, @eslint/js, typescript-eslint, @stylistic/eslint-plugin e eslint-plugin-react-hooks compatíveis.
Usar Prettier printWidth 120 e tabWidth 4; max-len continua obrigatório.
TypeScript deve usar compilador estável compatível; TS7 e parser TS6 podem exigir aliases oficiais lado a lado.
Não instalar parser incompatível por override nem confundir versão do parser com a do compilador.
Gerados pelo SDK são identificados por caminho e origem; não inserir comentários autorais ou editar vendor para passar
lint.

Depois de instalar e fixar as ferramentas de desenvolvimento:

```sh
npm ci
npx expo install --check
npx expo-doctor
npx tsc --noEmit
npx eslint . --max-warnings 0
npx prettier . --check
npx jest --ci
npx expo export --platform all
```

Export não substitui compilação Android/iOS nem testes em dispositivo. CI não baixa ferramentas sem versão fixada.
Jest usa jest-expo da matriz instalada; Testing Library React Native para comportamento e Maestro para E2E.
Se algum comando resolver pacote ausente via rede, configurar a dependência fixada antes de usar o job como evidência.

## Fontes

- [SDK Expo](https://docs.expo.dev/versions/latest/).
- [NativeWind estável](https://www.nativewind.dev/docs/getting-started/installation).
- [NativeWind v5 preview](https://www.nativewind.dev/v5/getting-started/installation).
- [ESLint Expo](https://docs.expo.dev/guides/using-eslint/).
- [Testes Expo](https://docs.expo.dev/develop/unit-testing/).
- [TypeScript 7](https://devblogs.microsoft.com/typescript/announcing-typescript-7-0/).
