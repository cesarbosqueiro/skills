---
name: anvil-php-code-protection
description: >-
  Proteção de código PHP próprio com encoder, loader e stubs; use ao projetar distribuição cifrada e compatibilidade.
---

# Proteção e distribuição PHP sênior

Escopo: proteger código próprio, empacotar, carregar e distribuir contrato público.
Documentação independente de outras skills; não inclui evasão de ferramentas de segurança do cliente.

## Leitura por demanda

- [quality.md](quality.md): qualidade e ferramentas.
- [architecture.md](architecture.md): encoder, loader e threat model.
- [compatibility.md](compatibility.md): autoload, Reflection e runtime.
- [stub-generation.md](stub-generation.md): contratos de stubs.
- [testing.md](testing.md): adulteração, distribuição e regressões.

Ler `quality.md` antes de produzir ou revisar código.

## Regras

- Encoder roda no build; loader é componente de runtime. Não distribuir segredo mestre nem encoder sem necessidade.
- Proteção define ameaça e limite real; não prometer segredo irrecuperável contra operador que controla o processo.
- Criptografia por biblioteca auditada, nonce único por chave, autenticação antes de liberar plaintext.
- Assinatura do produtor e AEAD cumprem papéis distintos; metadados relevantes entram na cobertura autenticada.
- Plaintext não toca disco no loader; buffer possui capacidade, comprimento, dono e limpeza em todo caminho controlado.
- Gerar stubs do fonte no build, nunca por decifração posterior no ambiente do cliente.
- Stubs não substituem runtime nem entram no autoload executável; paridade de contrato precisa ser testada.
- Formato desconhecido, dependência não suportada ou geração parcial são erros explícitos.
