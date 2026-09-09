# Criptografia aplicada

Usar biblioteca auditada e mantida. Libsodium é padrão de API de alto nível; OpenSSL EVP quando interoperabilidade
ou requisito de conformidade exigir; validar provider/build adequado, não inferir conformidade só pelo nome OpenSSL.
Não implementar primitivas próprias nem selecionar dependência sem verificar suporte e vulnerabilidades.

## Seleção

| Finalidade | Padrão |
|---|---|
| AEAD sem requisito de interoperabilidade diferente | XChaCha20-Poly1305 |
| AEAD interoperável | ChaCha20-Poly1305 ou AES-GCM com política de nonce específica |
| Senha | Argon2id com custo medido e parâmetro registrado |
| Derivar subchave de segredo uniforme | HKDF com separação de domínio |
| Assinatura | Ed25519 quando compatível com protocolo e requisitos |
| Acordo de chaves | X25519 seguido de derivação/protocolo autenticado apropriado |
| Aleatoriedade sensível | CSPRNG do SO ou API da biblioteca auditada |
| MAC genérico libsodium | crypto_auth, que utiliza HMAC-SHA512-256 |
| Interoperabilidade HMAC-SHA256 | crypto_auth_hmacsha256 ou EVP MAC configurado explicitamente |

A tabela é padrão de projeto, não afirmação de que todo algoritmo não listado seja inseguro.
Requisito diferente exige escolha documentada e validada contra biblioteca e protocolo; não implementar primitiva
caseira.
Proibir MD5/SHA1 para nova integridade de segurança, ECB, cifra sem autenticação e PRNG comum para segredo.

## AEAD e nonces

Validar ponteiros, tamanho fixo de nonce/chave, capacidade e limite de mensagem antes de invocar a biblioteca.
Saída falível começa com comprimento zero; plaintext só é liberado após autenticação bem-sucedida.
Tag e metadados autenticados têm cobertura definida; versão/algoritmo/keyId não podem ser adulterados sem detecção.
Nonce é único por chave; não precisa ser imprevisível quando a construção só exige unicidade.
XChaCha20 permite nonce aleatório de 24 bytes com risco de colisão desprezível dentro dos limites da construção.
AES-GCM precisa de orçamento por chave e estratégia segura: contador persistente/reserva de faixas ou política
probabilística quantificada. Reinício, múltiplos writers e restauração de backup não podem provocar reuso.
Teste amostral de nonces não prova unicidade futura; testar também persistência, concorrência e política de rotação.

## Chaves e falhas

Separar chaves por finalidade/cliente/protocolo usando contexto inequívoco na derivação.
Não usar segredo mestre distribuído a todos os clientes nem chave hardcoded/ofuscada no binário.
Rotação declara keyId, período de aceitação, revogação e rejeição de downgrade de algoritmo/versão.
Erro público de autenticação não diferencia detalhes úteis a oráculo; diagnóstico restrito não contém segredo.
Comparação sensível usa verificação constante em tempo da biblioteca; não reconstruir comparação manual.
Processamento de negócio depois da decifração pode depender do conteúdo; restrição de timing se aplica ao caminho
sensível.

## Fontes

- [AEAD libsodium](https://doc.libsodium.org/secret-key_cryptography/aead).
- [MAC libsodium](https://doc.libsodium.org/secret-key_cryptography/secret-key_authentication).
- [HMAC SHA2](https://doc.libsodium.org/advanced/hmac-sha2).
- [HKDF](https://www.rfc-editor.org/rfc/rfc5869).
