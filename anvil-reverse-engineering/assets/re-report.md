# Engenharia reversa: <ALVO> — <FUNCIONALIDADE>

**Mecanismo:** <uma frase com o que foi encontrado>
**Próxima ação:** <um passo concreto>

## Alvo

- Artefato: `<caminho>` · SHA-256 `<digest>` · versão `<versão>`
- Provedor: <Hopper | Ghidra | IDA | estático> · REA `<versão>`
- Pedido do usuário: <pergunta original>

## Checklist

| Status | Pergunta | Evidência |
| --- | --- | --- |
| ✅ | <pergunta respondida> | `ev_…` |
| 🟡 | <pergunta parcial> | `ev_…`; falta <dado> |
| ⬜ | <pergunta em aberto> | <motivo e o que destrava> |

## Como funciona

1. <ponto de entrada> — observado — `ev_…`
2. <transformação ou chamada> — inferido — `ev_…`
3. <resultado> — observado — `ev_…`

```text
<até dez linhas do trecho decisivo de pseudocódigo ou assembly>
```

## Desconhecidos

- <questão> — exige <autoridade, ambiente ou provedor>

## Reconstrução

- Casos de teste derivados: `<caminho>`
- Decisões de design próprias: <o que não veio da evidência>
