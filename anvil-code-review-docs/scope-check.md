# Validação de escopo

Executar antes de escrever o documento. A documentação é de entrega: o escopo precisa estar concluído.

## Requisitos

Montar internamente a relação entre requisito do cartão e evidência:

| Requisito ou critério de aceite | Evidência (arquivo:linha ou MR) | Situação |
| --- | --- | --- |

- Considerar descrição, critérios de aceite, subtarefas e comentários com mudança de escopo.
- Requisito já existente antes do diff conta como atendido, com evidência no código atual.
- Sem evidência no diff, no MR ou no código atual: não entregue.
- Parcial: não entregue.
- Alteração de tela ou banco feita no Maker não aparece no diff: confirmar pelo cartão, MR ou usuário.

## Bloqueios no código

- `dd`, `dump`, `var_dump`, `print_r`, `console.log` ou equivalente de depuração adicionado.
- TODO, FIXME, código comentado ou implementação provisória adicionados.
- Marcadores de conflito, arquivos não commitados relevantes ou commit fora do escopo do cartão.
- MR em draft, fechado sem merge ou com discussão não resolvida que altere o escopo.
- Testes do diff quebrados ou removidos sem substituição, quando houver execução disponível.

## Pendências

Havendo item não entregue ou bloqueio, não gerar o arquivo ainda.
Listar cada pendência como `requisito ou bloqueio → o que falta → arquivo:linha` e perguntar:

> Encontrei pendências no escopo do cartão. Deseja corrigir antes ou seguir com a documentação mesmo assim?

Corrigir: encerrar sem gerar o documento.
Seguir: gerar o documento sem avisos; as pendências ficam registradas apenas na resposta ao usuário.
Requisito ambíguo no cartão também é pendência: citar o trecho e perguntar a interpretação esperada.
