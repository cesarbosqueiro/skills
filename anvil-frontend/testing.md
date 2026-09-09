# Validação web

Vitest e Testing Library cobrem regras e componentes; Playwright cobre fluxos no browser em build de produção.
SSR/Server Components, auth, cache e ORM exigem integração real; não declarar suporte apenas por teste em jsdom.
Usar banco isolado e migrations reais; nunca executar fixtures destrutivas em banco de produção.
API falsa tipada serve para UI; contrato de API e adapter são verificados também contra implementação real.
axe/Playwright, teclado e revisão de semântica cobrem acessibilidade; ausência de alertas automáticos não prova WCAG.

Casos mínimos pertinentes: formulário inválido, falha do servidor, sessão expirada, duplo envio e concorrência.
Testar acesso entre usuários/tenants, invalidação de cache, navegação direta e atualização de página.
Testar mobile web, texto ampliado, focus-visible, leitor de tela nos fluxos críticos e traduções longas.
Definir orçamentos de bundle, experiência de carregamento e resposta em ADR e medir no ambiente escolhido.
Registrar ferramenta, versão, comando, escopo e resultado; build não substitui lint ou typecheck.
