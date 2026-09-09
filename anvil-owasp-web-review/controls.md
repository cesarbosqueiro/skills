# Controles e evidência web/API

Esta lista seleciona pontos de inspeção; mapear aos requisitos versionados aplicáveis, sem assumir cobertura completa.

## Identidade e autorização

- Login, recuperação, MFA quando necessário, revogação e rotação de sessão; evitar enumeração e bypass entre fluxos.
- Autorização por objeto, função e propriedade em leitura/escrita, inclusive exportação, upload, jobs e endpoints
  antigos.
- Tenant obtido de contexto confiável; ID do cliente não define isolamento. Testar queries, cache e filas entre tenants.
- Cookies e sessões conforme arquitetura; CSRF em autenticação por cookie, CORS explícito e OAuth/OIDC sem atalhos
  inseguros.
- JWT validado por biblioteca mantida com algoritmo, emissor, audiência e validade esperados; decodificar não é
  verificar.

## Entrada, saída e efeitos

- Queries ORM parametrizadas e allowlists de campos; verificar SQL raw, mass assignment e resolução de objetos
  aninhados.
- XSS em templates, Markdown, HTML rico, URLs e DOM; encoding depende do contexto e sanitização de biblioteca adequada.
- SSRF em importações, imagens, callbacks e redirects; considerar resolução de rede e destinos internos permitidos.
- Upload limita tamanho, tipo efetivo, localização, processamento e acesso; nome/MIME informado não comprova conteúdo
  seguro.
- Comandos, paths e desserialização não recebem entrada não confiável sem contrato apropriado.
- Custos por requisição, paginação, payload, upload e jobs têm limites; rate limit por conta/IP/tenant depende do caso.
- Webhook autentica origem, valida tempo/replay quando pertinente e deduplica efeito; retries não repetem cobrança.
- Transação e constraints protegem invariantes sob concorrência; efeitos externos precisam de consistência definida.

## Dados, configuração e cadeia de dependências

- Segredos fora do cliente, logs, imagens e histórico; rotação e privilégio mínimo têm responsável.
- Dados minimizados em respostas, cache, telemetria e backups; exclusão/retenção verificadas no fluxo completo.
- TLS e configuração de proxy confiável; não desligar verificação de certificado para corrigir conectividade.
- Erros não expõem stack, tokens ou detalhes internos; auditoria registra operação e identidade sem payload sensível.
- Dependências, lockfiles, plugins de build, scripts de instalação, artefatos e identidade de CI possuem origem
  verificável.
- Imagem/container e configuração de produção não mantêm endpoints de debug nem permissões de desenvolvimento.
- APIs externas passam por validação e timeout; resposta de fornecedor não vira fonte confiável só por vir de HTTPS.
- Inventário inclui versões e endpoints obsoletos; documentação/OpenAPI não prova ausência de rotas não documentadas.

## Risco e rastreabilidade

Diferenciar falta de ORM/ADR/tipagem de uma exploração demonstrada; registrar governança separadamente.
OWASP Top 10:2025 inclui tratamento de condições excepcionais; revisar falhas e estados incompletos, não só sucesso.
API Top 10:2023 acrescenta lentes de negócio, consumo de recursos e integrações; usar com ASVS, sem substituir
controles.
Selecionar ID exato na fonte versionada e registrar URL; se não verificado, indicar mapeamento pendente.

## Fontes

- [Top 10:2025](https://owasp.org/Top10/2025/).
- [API Top 10:2023](https://owasp.org/API-Security/editions/2023/en/0x11-t10/).
- [Cheat Sheets OWASP](https://cheatsheetseries.owasp.org/).
