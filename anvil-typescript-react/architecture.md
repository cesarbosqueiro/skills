# Arquitetura TypeScript/React

## Módulos

Separar regra pura, coordenação e adapters conforme dependências reais. Não impor container para função pura.
Hook coordena estado/efeito reutilizável; componente visual recebe props mínimas e não importa entidade arbitrária.
Context compartilha dependência ou estado delimitado; não é depósito global de tudo que a aplicação conhece.
Store global somente quando houver estado compartilhado com dono, escopo e duração definidos.
Strategy para comportamento substituível; Adapter para rede/storage; reducer para transições não triviais.
Não introduzir classe, registry, repository ou event bus quando uma função e um tipo resolverem.

## Estado e fronteiras

Distinguir estado remoto, estado do formulário e estado de apresentação. Não duplicar estado derivável sem necessidade.
Transições têm casos explícitos para idle/loading/success/error quando essa distinção pertence ao contrato.
Union discriminada e never verificam exaustividade estática; dados de rede ainda exigem validação runtime.
Client de rede tipado centraliza parsing, autenticação, erro sanitizado, correlação e cancelamento.
Formato conhecido ganha DTO validado; unknown nunca é resolvido por cast sem prova.
Definir ausente/null/vazio, limites de payload, números exatos e formato temporal na borda.

## Concorrência de requests

Operação substituída cancela a anterior quando possível e ignora resposta obsoleta por identidade da operação.
Não permitir resposta antiga sobrescrever seleção, filtro ou tenant atual.
Dupla submissão tem proteção de UX e idempotência no servidor quando puder duplicar efeito.
Cache inclui tenant e contexto de autorização relevante; limpar/inutilizar ao trocar identidade.
Atualização otimista declara rollback, conflito e reconciliação com estado autoritativo.
Efeito React tem cleanup simétrico; StrictMode não pode duplicar efeito de negócio.
Não usar useEffect para calcular valor puro que poderia ser derivado na renderização.

## Segurança e execução

Backend valida autorização, preço e transição de estado. Cliente pode validar formato e calcular projeção de UX.
Módulo TypeScript de servidor pode conter domínio; classificar a superfície antes de aplicar restrições de browser.
Nunca inserir HTML não confiável nem executar string como código. URLs de navegação passam por política de destino.
Window/document ficam em adapters quando houver SSR, portabilidade ou necessidade real de isolamento em testes.
Não ler browser globals na inicialização de módulo compartilhado com servidor.
Segredos nunca entram no bundle; serialização servidor→cliente usa lista explícita de campos públicos.
