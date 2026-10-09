---
name: anvil-php-zend-extension
description: >-
  Engenharia de extensões PHP em C sobre Zend Engine; use ao criar ou revisar ABI, zval, hooks e lifecycle nativo.
---

# Extensões Zend sênior

Escopo: adapter nativo PHP/Zend e sua biblioteca C. Esta documentação não depende de outra skill.

## Leitura por demanda

- [quality.md](quality.md): toolchain e limites.
- [architecture.md](architecture.md): isolamento e memória C.
- [zend-engine.md](zend-engine.md): ABI e lifecycle.
- [testing.md](testing.md): PHPT e matriz de execução.

Ler `quality.md` antes de produzir ou revisar código.

## Regras

- Usar headers reais do PHP-alvo; declarar matriz PHP/ABI/SAPI/NTS/ZTS/arquitetura efetivamente suportada.
- C puro não inclui php.h; adapter traduz tipos, falhas e lifecycle sem mover regra de negócio para macros Zend.
- Zval e zend_string têm ownership explícito; copiar referência não equivale a transferir posse.
- API exportada tem arginfo completo, parsing validado e nomes exigidos pelo contrato Zend preservados.
- Validar capacidade, comprimento, alinhamento e overflow antes de tocar buffer de usuário.
- Erro em biblioteca não encerra o processo por conveniência; definir exceção PHP e limpeza nativa.
- Nenhum contexto por requisição em static mutável; globals de módulo usam lifecycle e mecanismo ZTS corretos.
- Não prometer suporte a versão, JIT ou OPcache sem teste da combinação real.

## Extensão compilada com REA

Conferir o `.so`/`.dll` gerado para cada combinação da matriz:

- ELF Linux: `inspect_binary_layout` para símbolos exportados, dependências e mitigações do build.
- `open_binary` e busca de strings por caminho de build, mensagem de debug ou dado sensível embutido.

Requer o servidor MCP `rea` (pacote `rea-agents`). Ausente: rodar
`npx -y rea-agents@latest doctor --client <claude_code|codex> --json` e registrar a inspeção como não executada;
não alterar a configuração do agente sem plano e aprovação. Cada conclusão cita o Evidence ID retornado.
