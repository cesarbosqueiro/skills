# Encoder e loader

Escolher fonte cifrada ou bytecode serializado por requisito real; não misturar estratégias sem necessidade.
Fonte cifrada usa compilador do runtime-alvo; bytecode exige formato e compatibilidade de engine muito mais restritos.
Core de formato é independente de Zend e IO; adapter nativo traduz lifecycle/erros usando headers do PHP-alvo.

## Pacote

Formato define magic, versão, algoritmo, keyId, nonce, comprimentos, assinatura e limite de payload.
Serialização define endianness e ordem; nunca despejar struct C com padding no arquivo.
Rejeitar tamanho inválido antes de alocar; verificar autenticidade e cobertura do cabeçalho antes de confiar nos
metadados.
Assinatura do produtor protege origem mesmo se chave de decifração de cliente vazar; privada permanece no build.
Chave por cliente/finalidade deriva de segredo uniforme com HKDF e contexto inequívoco, ou esquema equivalente auditado.
Libsodium XChaCha20-Poly1305 é padrão AEAD; nonce 24 bytes aleatório por mensagem, sem reuso por chave.
MAC crypto_auth usa HMAC-SHA512-256; não confundir com HMAC-SHA256 em interoperabilidade.
Rotação, revogação e proteção contra downgrade são parte do protocolo; chave nunca é hardcoded ou entregue em argv.

## Runtime nativo

Buffer de entrada tem tamanho limitado; saída tem capacidade explícita e comprimento zero no erro.
Comprimento de ciphertext inclui tag; não limpar plaintext com esse tamanho sem provar capacidade.
Segredo usa sodium_memzero/equivalente e verificador constante em tempo; allocator libera na família correta.
Zval/string têm cópia, empréstimo e refcount explícitos. Callback/compilador pode lançar ou provocar bailout.
Hooks guardam anterior, delegam entrada comum e respeitam ordem/restauração com outros módulos.
State por requisição não fica em static; matriz Zend inclui NTS/ZTS e SAPI reais.

## Limites e entrega

OPcache/JIT/preload possuem estratégia e testes próprios. Não inventar flag universal que impede cache de opcode.
Cache customizado só se custo/ameaça justificarem; cache compartilhado não pode cruzar licença/tenant indevidamente.
Administrador com controle do processo pode observar execução e memória; delimitar objetivo e ameaça com honestidade.
Anti-tamper detecta e recusa com erro explícito; não esconder comportamento de ferramentas de segurança.
Licenciamento define indisponibilidade remota, expiração, tolerância e privacidade de dados coletados.
Publicação do conjunto pacote+stub+manifesto é atômica; falha preserva release anterior.
