# Método de investigação

## 1. Localizar o sintoma

Partir do artefato mais concreto do relato: comando enviado, mensagem de erro, query, rota ou campo.

```bash
git grep -n "<trecho literal>" origin/<base> -- '*.php'
```

Seguir a chamada até a origem do valor defeituoso. Registrar a cadeia `classe::método` → `classe::método`.
Não encontrado no repositório: verificar se a tela, o CRUD ou a coluna vêm do Maker e registrar.

## 2. Encontrar o commit de origem

```bash
git blame -w -M -C -L <ini>,<fim> origin/<base> -- <arquivo>
git log origin/<base> -L '/function <metodo>/,+<n>:<arquivo>' --format='=== %h %ad %an %s' --date=short
git log origin/<base> -S '<trecho>' --format='%h %ad %s' --date=short -- <arquivo>
git log origin/<base> -G '<regex>' --format='%h %ad %s' --date=short -- <arquivo>
```

- `blame` aponta a última mão na linha; refactor (`chore`, `CodeSniffer`, `php insights`, rename) não é origem.
- Comparar o método antes e depois de cada commit candidato com `git show <commit>^:<arquivo>`.
- A origem é o primeiro commit em que o comportamento observável muda, não em que a linha muda.
- Commits com a mesma mensagem repetida em datas próximas são reenvios ou cherry-picks; usar o mais antigo.

## 3. Armadilhas que já geraram retrabalho

Verificar cada uma no commit de origem:

- **Variável reaproveitada:** o nome continua, o conteúdo muda; a chamada antiga aparece só como linha de
  contexto no diff e passa no review. Ex.: lista de IPs vira lista de CIDRs e segue para comando que exige IP.
- **Grupo opcional virou obrigatório:** regex reescrita perde `(?:...)?` e descarta silenciosamente um formato
  que um cartão anterior passou a aceitar. Ex.: `IP` sozinho deixa de casar quando `to IP` vira obrigatório.
- **Filtro silencioso:** `array_filter`, `continue` ou `?? null` somem com o caso não tratado sem log nem erro.
- **Mock sem argumento:** `->method(...)->willReturn(...)` sem `->with(...)` aceita qualquer entrada e mantém o
  teste verde com o defeito.
- **Teste reescrito no lugar:** o teste do cartão anterior é adaptado ao novo formato e perde o cenário original.
- **Lógica duplicada:** o mesmo parser em service e helper; corrigir um só deixa o outro com o defeito.
- **Otimização que muda semântica:** "consultar só o primeiro" no lugar de "consultar todos" altera o resultado.

## 4. Mapear commit → cartão

```bash
git log --merges --ancestry-path --reverse --format='%h %ad %s' --date=short <commit>..origin/<base> | head
git branch -r --contains <commit>
```

- O primeiro merge com nome de branch de cartão na ancestralidade identifica o cartão de origem.
- `git branch -r --contains` lista muitas branches posteriores; usar apenas como apoio.
- Commit já presente na base antes do merge de um cartão não pertence a esse cartão:
  `git merge-base --is-ancestor <commit> <merge>^1`.

## 5. Entender o porquê

Ler, nesta ordem, e registrar o que cada um diz sobre o trecho defeituoso:

1. Problema, critérios de aceite e DoD do cartão de origem.
2. Descrição do MR e "Solução Técnica Implementada".
3. Discussão do review no MR e comentários do cartão.
4. Diff do commit de origem no método afetado.

Classificar a intenção:

| Classe | Critério |
| --- | --- |
| Requisito | O cartão ou o MR pede explicitamente o comportamento que hoje é defeito. |
| Decisão de review | Comentário do review pediu a mudança. |
| Efeito colateral | Nenhuma fonte cita o trecho; o defeito decorre de outra mudança do mesmo diff. |
| Refactor | Commit sem mudança funcional pretendida alterou o comportamento. |

Requisito ou decisão de review conflitante com o cartão atual é conflito de regra de negócio: levar ao usuário.

## Histórico dos arquivos

```bash
git log origin/<base> --format='%h %ad %an | %s' --date=short -- <arquivos do fluxo>
```

Agrupar commits por cartão (via passo 4) e montar a linha do tempo do fluxo.
Mais de dois cartões corrigindo o mesmo método indica fluxo instável: registrar e aplicar
[regression-check.md](regression-check.md) a todos eles.
