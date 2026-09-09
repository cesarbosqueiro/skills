# Fronteiras e hardening

Parser define cursor <= comprimento como invariante, com cada leitura validada antes de avançar.
Entrada malformada, truncada, desconhecida ou excessiva é rejeitada sem alocação/loop não limitado.
Definir teto de bytes, elementos, profundidade, trabalho e expansão de dados comprimidos.
Modelo de ameaça registra origem, autenticidade, adulteração, vazamento, abuso de recursos e privilégio necessário.
Registrar no documento de arquitetura/PR, nunca em comentários de implementação.

## IO e sistema

Arquivo aberto é validado pelo handle; tratar symlink, troca entre checagem e uso e permissões conforme plataforma.
Não montar comando shell com entrada. Executar programa fixo com argv separado e limites de tempo/saída.
Segredo não entra em argv. RNG e fonte de chave falíveis retornam erro, sem fallback previsível.
Processo usa menor privilégio necessário; biblioteca não muda privilégios/configuração global silenciosamente.
Dependências e toolchain possuem versão resolvida; avaliar vulnerabilidades aplicáveis antes do release.

## Verificação

Compilar com warnings de segurança e análise de fluxo. Clang-tidy/cppcheck não substituem contratos de ownership.
ASan/UBSan nos testes; TSan em build separado quando houver threads; fuzzing por parser e corpus de regressão.
MSan/Valgrind quando o risco exigir e dependências/toolchain estiverem preparados.
Grep de APIs é triagem com falsos positivos e negativos; não comprova zeroing nem comparação constante em tempo.
Nenhum script pode declarar sucesso após pular ferramenta obrigatória ou ignorar erro de leitura da árvore.
