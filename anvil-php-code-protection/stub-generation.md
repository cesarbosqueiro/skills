# Stubs de API PHP

Stub descreve contrato para análise/IDE; não é implementação executável e não deve entrar no autoload de produção.
Gerar do fonte antes da cifração. Parser AST apropriado à gramática-alvo; nenhuma extração por regex de PHP.

## Conteúdo

Preservar nomes, visibilidade, herança, interfaces, traits, enums, atributos e referências de tipo resolvidas.
Remover imports depois de resolver nomes nativos; PHPDoc com aliases exige resolução própria ou preservação de imports.
Por isso, o gerador local preserva imports: NameResolver não reescreve automaticamente tipos dentro de PHPDoc.
Preservar docblocks de contrato necessários; remover comentários comuns sem alterar strings que parecem comentários.
Esvaziar corpos de funções/métodos concretos e property hooks; manter abstratos/interfaces sem corpo.
Rejeitar declarações condicionais e código executável no topo: removê-los silenciosamente pode mudar API ou ocultar
falha.
Constantes/defaults são parte do contrato: preservar expressão declarativa válida, sem avaliar código.
Não trocar default não nulável por null. Política de exposição de constantes/defaults deve ser decidida no produto.
Qualquer expressão não suportada ou potencialmente executável em declaração deve falhar, sem artefato parcial.
Preservação é semântica de API, não promessa byte a byte da formatação do fonte.

## Publicação

Percorrer fonte recursivamente, preservar caminhos relativos e rejeitar symlink, colisão e destino dentro da fonte.
Destino existente é recusado. Gerar todos os arquivos, validar sintaxe e só então publicar o diretório final.
Entrada vazia é erro. Mesma fonte e versão de parser produzem mesmos bytes.
Falha de leitura, escrita, parsing ou lint termina com status não zero e sem release parcial.
Não sobrescrever fonte. Não carregar classe do stub para medir API se isso provocar efeitos ou colidir com classe real.
Comparar AST de contrato com fonte; php -l sozinho não comprova paridade nem correção de types em PHPDoc.

## Ferramenta local

`php scripts/generate-stubs.php SOURCE DESTINATION` usa PHP 8.4+ e nikic/php-parser fixado em composer.lock.
O runtime de lint é o PHP que executa o script; isso não comprova compatibilidade com PHP anterior.
Sintaxe anterior exige job adicional no PHP-alvo. O script não cifra nem carrega pacote protegido.
Executar `composer install` dentro de scripts quando a dependência não estiver disponível.
Artefatos podem preservar assinatura legada longa; o gerador recusa linha acima de 120 até existir reformatação segura.
Não alterar nome de API de terceiro apenas para cumprir nomenclatura de código novo.

O diretório pai de saída deve ser confiável e não sofrer alterações por outros processos durante a publicação.
O lock por destino coordena instâncias deste gerador; não impede escritores externos que ignorem o protocolo.
Interrupção forçada pode deixar staging/lock para inspeção e remoção manual após confirmar ausência de processo ativo.
