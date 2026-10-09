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

## Verificação adversarial com REA

Testar a própria proteção como um operador faria, só em artefatos do produtor:

- Pacote de distribuição: `open_binary` + `inspect_artifact` confirmam ausência de plaintext, encoder e chave mestra.
- Loader nativo: `open_binary` e busca de strings e funções por segredo, chave fixa ou caminho de debug.
- ELF Linux: `inspect_binary_layout` comprova PIE, RELRO, NX e canário declarados no build.
- Achado vira caso em [testing.md](testing.md); limite real de proteção vai para o threat model.

Requer o servidor MCP `rea` (pacote `rea-agents`). Ausente: rodar
`npx -y rea-agents@latest doctor --client <claude_code|codex> --json` e registrar a inspeção como não executada;
não alterar a configuração do agente sem plano e aprovação. Cada conclusão cita o Evidence ID retornado.
