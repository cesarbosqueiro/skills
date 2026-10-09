# Método e evidência

## Investigação em etapas

1. Resolver identidade do alvo pela conversa e pelo workspace antes de perguntar de novo.
2. Reaproveitar sessão REA, banco de análise, bookmarks e evidência anteriores; não abrir sessão duplicada.
3. Começar pelo menor overview útil. Seguir cada pergunta do ponto de entrada, pelos dados e mudanças de estado,
   até o resultado.
4. Ler recursos e configuração empacotados quando afetam a pergunta, com parser do formato. Nome de arquivo,
   string solta ou layout não provam comportamento.
5. Runtime só quando a evidência estática não responde e o usuário autorizou executar ou observar o alvo.
6. Perguntas independentes podem ir a subagentes, cada um com escopo distinto e a evidência já obtida; retornam
   fontes, conclusões e lacunas.
7. Nunca repetir uma chamada idêntica. Follow-up só quando o resultado deixa uma pergunta concreta sem resposta.

## Ledger de achados

Cada linha do ledger: pergunta, conclusão, tipo (observado, inferido, desconhecido), Evidence IDs, limite da busca.

- Observado: valor que o REA leu do artefato ou capturou em runtime.
- Inferido: pseudocódigo, pareamento IPC, papel de bundle por convenção de caminho, seletor EVM.
- Desconhecido: cobertura incompleta, provedor indisponível, reflexão, chamada dinâmica.
- Pseudocódigo e endereços são observações de análise, não código-fonte original.
- Análise estática nunca afirma execução, alcance em runtime ou aplicação de política.
- Busca negativa vale só dentro do limite declarado; sem cobertura completa, ausência é desconhecida.

Ferramentas do ledger: `record_unknown` registra a questão em aberto com evidências a favor e contra;
`update_unknown` exige a revisão atual (revisão antiga: reler, não insistir). Só evidência observada resolve.

## Comparações

Afirmar equivalência ou ausência só com conjuntos de páginas completos e compatíveis.

- `compare_artifacts`: inventário por caminho, conteúdo, metadados e relações.
- `compare_functions`: funções explícitas, não correspondência difusa do binário inteiro.
- `compare_bundles`: membros e histórico de desconhecidos.
- `find_changed_behavior`: diferenças estáticas são candidatas, não prova de causa.
- `build_call_path`: dossiês do mesmo artefato e provedor; fronteira incompleta torna a ausência desconhecida.
- `correlate_static_and_runtime`: mapeamentos explícitos; padrão coincidente é hipótese.
- `verify_reconstruction`: aprova só as afirmações declaradas da especificação, não equivalência global.

## Referências de evidência

Servidores que anunciam referências retidas aceitam `{"kind":"retained-evidence","evidence_id":"ev_<hex>"}` no
lugar da evidência completa, na mesma conexão MCP. `close_binary` apaga essas referências: exportar com
`export_evidence_bundle` antes de fechar quando a evidência precisa sobreviver.

## Reconstrução

Quando o usuário pede uma versão própria da funcionalidade:

1. Especificar o comportamento observado como casos de teste antes de escrever código.
2. Implementar com as ferramentas normais do projeto, sem copiar código, strings ou assets do alvo.
3. Marcar no código e no relatório o que veio de evidência e o que é decisão de design.
4. Validar contra os casos; `verify_reconstruction` quando houver especificação tipada.
