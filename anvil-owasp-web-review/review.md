# Método de revisão web/API

## Preparação

Definir superfície: rotas, handlers, jobs, webhooks, uploads, templates, build, infra e dependências da aplicação.
Para revisão de diff, fixar base e head; ler contexto fora do diff quando necessário para avaliar a mudança.
Inventariar dados sensíveis, atores, tenants, identidades técnicas, depósitos de segredo e fronteiras de confiança.
Descrever abuso plausível com ativo, entrada, privilégio inicial, controle esperado e efeito.
Registrar nível ASVS escolhido por risco em ADR; aplicações com autenticação/dados sensíveis normalmente partem de L2.
Se o escopo for amostrado, listar controles selecionados e não alegar verificação integral do nível.

## Execução

Revisar primeiro autorização, exposição de dados e efeitos irreversíveis; seguir o fluxo completo, não apenas o
controller.
Para cada operação crítica, comparar anônimo, usuário legítimo, outro usuário e outro tenant com dados sintéticos.
Verificar no servidor: UI oculta, UUID imprevisível, validação TypeScript e middleware genérico não provam autorização.
Testes de concorrência/replay precisam de orçamento e ambiente apropriados; não provocar cobrança real para provar
duplicação.
Se houver correção autorizada, adicionar teste que falhe no comportamento vulnerável e passe após a correção.
Não reescrever arquitetura por preferência: propor ADR quando o controle exigir mudança estrutural.

## Ferramentas por capacidade

Semgrep local com regras fixadas para SAST; análise especializada da linguagem complementa regras genéricas.
Gitleaks para segredos com saída redigida; resultado não pode expor valores descobertos no relatório ou terminal
compartilhado.
SCA por lockfile/ecossistema, como auditor do package manager, OSV-Scanner ou Dependency-Check quando aplicável.
Verificar suporte real do analisador à linguagem e ao lockfile; ferramenta sem parser pertinente não conta como
cobertura.
ZAP em ambiente controlado para DAST. Baseline também gera tráfego e não comprova autorização ou lógica de negócio.
Não subir código ou relatórios privados para SaaS sem autorização; documentar retenção e redaction se o envio for
autorizado.
Scanner sem findings exige revisar logs de erro, alcance autenticado e páginas/rotas realmente exercitadas.

## Entrega

Relatar achados por risco, reproduções mínimas sanitizadas, controle exato e remediação que cabe no projeto.
Matriz registra cada controle selecionado, evidência, aplicabilidade e lacunas; ADR registra risco aceito por dono
explícito.
Se não houver achados confirmados, descrever o que foi examinado e o que continua desconhecido.

## Fontes

- [ASVS](https://owasp.org/www-project-application-security-verification-standard/).
- [WSTG](https://owasp.org/www-project-web-security-testing-guide/).
- [Semgrep](https://semgrep.dev/docs/running-rules).
- [Gitleaks](https://github.com/gitleaks/gitleaks).
- [ZAP baseline](https://www.zaproxy.org/docs/docker/baseline-scan/).
