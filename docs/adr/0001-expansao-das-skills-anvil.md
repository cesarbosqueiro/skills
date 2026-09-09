# ADR 0001: separar descoberta, implementação, design e revisão de segurança

- Estado: aceito por delegação para criação das skills.
- Data: 2026-09-09.
- Responsável pela implementação documental: agente nesta sessão.
- Evidência: pedido do usuário para criar novas skills independentes seguindo os padrões Anvil e exigindo ADRs.
- Escopo da decisão: organização e padrões deste catálogo; não aceita decisões de produtos futuros em nome do usuário.

## Contexto

O catálogo existente cobre linguagens e especialidades, mas faltam definição de projetos, Expo, composição web,
design de telas e revisão de segurança OWASP. O usuário solicitou incorporar grill-with-docs e grill-me,
usar ferramentas consolidadas, evitar CSS puro, exigir TypeScript tipado, ORM e decisões documentadas.
As skills não devem depender de outras skills nem ser instaladas no Codex ou Claude nesta tarefa.

## Alternativas

Uma skill única simplificaria o catálogo, mas misturaria entrevistas, produto, código e avaliação de segurança.
Referenciar diretamente as skills de entrevista reduziria duplicação, mas criaria dependência de instalação externa.
Separar só por plataforma manteria revisão de segurança acoplada à implementação e dificultaria avaliação independente.

## Decisão

Criar seis pacotes independentes: project-discovery, expo, frontend, screen-design, owasp-web-review e
owasp-mobile-review.
Reproduzir contrato de qualidade e template de ADR localmente em cada pacote.
A descoberta incorpora entrevista de uma decisão por vez, investigação de fatos e registro progressivo de
glossário/ADRs.
Todas as áreas de decisão de produto/engenharia precisam de ADR; decisões relacionadas podem compartilhar documento.
Registrar defaults como decisões explícitas do projeto, não como aceitação presumida de qualquer escolha do agente.

Web prioriza React, Next.js ou Vite conforme renderização, Tailwind e componentes acessíveis de shadcn/ui.
Mobile prioriza Expo/Router, dependências da matriz do SDK e NativeWind estável compatível.
Persistência usa ORM no backend e, quando necessário, Drizzle com SQLite local no mobile.
Ferramentas opcionais de estado/formulários só entram por capacidade necessária; não instalar uma lista inteira por
padrão.
Última versão significa stable mantida compatível: dist-tag latest e número maior não bastam.
Revisão web usa ASVS/WSTG e Top 10 web/API; mobile usa MASVS/MASTG com evidência própria da plataforma.
As revisões distinguem controles de segurança, lacunas de engenharia e limitações de cobertura.

## Consequências

Há duplicação intencional para distribuição isolada. Mudanças do contrato comum precisam revisar as cópias pertinentes.
Separação exige descrições claras: frontend compõe aplicações; TypeScript/React geral cobre contratos da
linguagem/componentes.
Fontes de versões envelhecem; cada execução deve revalidar releases, peers, engines e manutenção.
Templates não são exemplos de decisões aceitas; devem ser preenchidos com fatos e aceitação/delegação reais.
Não há implantação de aplicação ou auditoria de alvo real neste trabalho.

## Verificação e revisão

Validar metadados, nomes, links locais, isolamento de referências e limite de 120 colunas.
Exercitar os três assets ESLint com fixtures válidas e inválidas em ambiente temporário.
Revisar cenários de dependência ausente, preview no registry, revisão sem binário e projeto com decisão pendente.
Se escopo futuro crescer, extrair a especialidade e preservar o contrato completo em cada pacote.

## Evidências consultadas

- Referências locais grill-me, grill-with-docs, grilling e domain-modeling, lidas nesta sessão.
- [Matriz Expo](https://docs.expo.dev/versions/latest/).
- [NativeWind estável](https://www.nativewind.dev/docs/getting-started/installation).
- [NativeWind preview](https://www.nativewind.dev/v5/getting-started/installation).
- [Next.js](https://nextjs.org/docs/app/getting-started/installation).
- [Tailwind](https://tailwindcss.com/docs/installation/using-vite).
- [shadcn/ui](https://ui.shadcn.com/docs/installation).
- [ASVS](https://owasp.org/www-project-application-security-verification-standard/).
- [MASVS](https://mas.owasp.org/MASVS/).
