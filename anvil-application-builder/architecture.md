# Schema e geração

IR tem schemaVersion explícita e parser runtime que rejeita campos desconhecidos, tamanhos abusivos e referências
inválidas.
Tipos estáticos derivam do parser ou têm testes de paridade; não manter duas fontes independentes de contrato.
Cada nó é readonly e snapshots não compartilham estruturas mutáveis sem ownership definido.
Versionar schema, compiler, runtime, templates e targets; combinação incompatível falha antes da geração.
Migração de schema é função explícita e testada, sem interpretação implícita de latest.

## Camadas

Schema não importa UI, ORM ou aplicação gerada. Compiler opera no IR e produz conjunto de arquivos descritos como dados.
Target traduz IR para plataforma; sistema de arquivos e formatter são adapters de publicação.
Design system genérico não importa entidade específica de projeto. Editor do Builder é aplicação separada.
Padrão de projeto só existe para variação real de target, armazenamento, rendering ou extensão.

## Ownership e publicação

Manifesto externo ao código identifica arquivos gerados e extensões humanas; não inserir comentário @generated.
Compiler nunca lê generated como fonte nem sobrescreve arquivo fora da allowlist de destino.
Resolver caminhos canônicos, rejeitar traversal e symlinks que escapem da raiz antes de escrever.
Gerar em staging, validar todos os arquivos e publicar atomicamente na unidade suportada pelo filesystem/deploy.
Falha preserva artefato anterior; não deixar versão parcialmente nova. Limpeza só remove caminhos possuídos pelo
manifesto.
Entrada e saída não podem coincidir. Lock de publicação impede duas gerações conflitantes.
Mesma entrada e versões geram mesmos bytes; ordenar saídas e não incorporar relógio, aleatoriedade ou caminho local.

## Visibilidade

Classificar serverOnly e restricted antes da projeção para cliente. Nada desses campos entra no bundle/UI/contrato
frontend.
Schema de servidor pode conter campos serverOnly necessários; não proibir indiscriminadamente todo artefato backend.
Restricted exige política de projeção e autorização do servidor, nunca só botão escondido.
ID desconhecido de Action ou Form Event falha compile; runtime rejeita incompatibilidade detectada após deploy.
