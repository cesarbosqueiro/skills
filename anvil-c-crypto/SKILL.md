---
name: anvil-c-crypto
description: >-
  Engenharia C para bibliotecas nativas, criptografia e parsers seguros; use ao implementar ou revisar C de segurança.
---

# C e criptografia sênior

Escopo: C, memória, parsers, primitivas de bibliotecas auditadas e protocolos defensivos.
Nenhuma dependência de PHP, Zend, encoder comercial ou outra skill.

## Leitura por demanda

- [quality.md](quality.md): compiladores, flags e limites.
- [architecture.md](architecture.md): módulos e contratos de retorno.
- [memory-security.md](memory-security.md): ownership e buffers.
- [cryptography.md](cryptography.md): primitivas e nonces.
- [cybersecurity.md](cybersecurity.md): fronteiras e hardening.
- [testing.md](testing.md): vetores, fuzzing e sanitizers.

Ler `quality.md` antes de produzir ou revisar código.

## Regras C

- Definir padrão C e plataformas suportadas no build; C17 como base portátil, recursos C23 só com suporte verificado.
- APIs exportadas têm prefixo de módulo, nomes declarativos e contrato explícito de ownership.
- Uma unidade de compilação trata uma responsabilidade; struct opaca quando encapsulamento proteger invariantes reais.
- Não criar vtable sem substituição real. Funções e structs concretas são adequadas para lógica pura coesa.
- Primitivas criptográficas vêm de biblioteca auditada e mantida; não implementar cifra, MAC, KDF ou RNG próprios.
- Validar entrada e tamanho antes de acesso a buffer; toda saída falível declara estado no erro.
- Nenhuma comparação de segredo por memcmp/strcmp; usar verificador criptográfico apropriado.
- Segredos têm duração mínima, limpeza não eliminável pelo otimizador e nenhum log ou persistência acidental.
- Não alterar configuração global do processo hospedeiro sem contrato explícito da aplicação.

## Binário compilado com REA

Conferir o artefato final, não só o fonte e as flags:

- ELF Linux: `inspect_binary_layout` comprova PIE, RELRO, NX, canário e símbolos exportados.
- Outros formatos: `open_binary` e busca de strings por segredo, chave fixa ou mensagem de debug.
- Funções críticas: pseudocódigo do provedor confirma que comparação constante e limpeza não foram eliminadas.

Requer o servidor MCP `rea` (pacote `rea-agents`). Ausente: rodar
`npx -y rea-agents@latest doctor --client <claude_code|codex> --json` e registrar a inspeção como não executada;
não alterar a configuração do agente sem plano e aprovação. Cada conclusão cita o Evidence ID retornado.
