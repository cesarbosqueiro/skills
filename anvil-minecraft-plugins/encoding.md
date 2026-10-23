# Encoding UTF-8

Tudo é UTF-8: código-fonte, YML, tradução, console, arquivos, banco, Redis e payloads.
O plugin nunca depende do charset padrão da JVM ou do sistema; ele declara UTF-8 em toda fronteira.
Acento quebrado em mensagem, nome de jogador ou item é defeito de entrega.

## Servidor

Java 18+ usa UTF-8 como `file.encoding` padrão (JEP 400), mas console e nomes de arquivo seguem o locale do host.
O script de início de todo servidor da network fixa os três pontos:

```sh
export LANG=C.UTF-8
export LC_ALL=C.UTF-8
exec java -Dfile.encoding=UTF-8 -Dstdout.encoding=UTF-8 -Dstderr.encoding=UTF-8 \
    -Xms4G -Xmx4G -jar paper.jar --nogui
```

Fragmento: heap e flags de GC são decisão de ops; as linhas de encoding são obrigatórias.
Em container, `LANG` e `LC_ALL` vão no ambiente da imagem; no Windows, o serviço roda com code page 65001.
`-Dfile.encoding=COMPAT` é proibido: devolve o charset legado do host.

## Verificação no load

No `onEnable`, antes de carregar tradução, o plugin confere `Charset.defaultCharset()`, `stdout.encoding` e
`sun.jnu.encoding`. Qualquer um diferente de UTF-8 gera WARN `console.load.encoding` com o valor encontrado e as
flags acima. O plugin segue funcionando, porque não usa o charset padrão; o aviso protege console e logs.
Fixture de teste confirma que o plugin lê e grava acentos com a JVM em charset legado.

## Código

- Leitura e escrita de texto sempre com `StandardCharsets.UTF_8` explícito.
- `Files.readString(path, UTF_8)`, `Files.newBufferedReader(path, UTF_8)`, `new InputStreamReader(stream, UTF_8)`.
- `String#getBytes()` e `new String(bytes)` sem charset são proibidos; Error Prone `DefaultCharset` é erro no build.
- `FileReader`, `FileWriter` e `PrintWriter` só com o construtor que recebe charset.
- Recurso do jar (`getResource`) é lido como bytes e decodificado em UTF-8, nunca com reader padrão.
- YML do plugin carregado com reader UTF-8; arquivo salvo sem BOM.
- Comprimento de texto visível conta code points (`codePointCount`), não `length()`, quando há limite de exibição.

## Build e repositório

`JavaCompile` com `options.encoding = "UTF-8"`; `processResources` com `filteringCharset = "UTF-8"`.
JVM de teste com `-Dfile.encoding=UTF-8`, e uma suíte extra com charset legado para provar independência do default.
`.editorconfig` com `charset = utf-8` e `.gitattributes` com `* text=auto eol=lf`; arquivo com BOM é rejeitado.
Checkstyle roda com `charset` UTF-8, conforme o asset.

## Banco e Redis

Banco, tabelas e conexão em `utf8mb4`; `utf8`/`utf8mb3` não guarda emoji nem todo caractere de nome.
Collation `utf8mb4_0900_ai_ci` no MySQL 8+ ou `utf8mb4_uca1400_ai_ci` no MariaDB 11+; uma só em toda a network.
Toda `CREATE TABLE` declara `DEFAULT CHARSET=utf8mb4` e a collation escolhida; não herdar default do servidor.
Conexão JDBC declara o charset quando o driver aceita (`characterEncoding=UTF-8` no Connector/J).
Lettuce usa `StringCodec.UTF8` explícito; payload JSON é serializado e lido em UTF-8.

## Fontes

- [JEP 400](https://openjdk.org/jeps/400).
- [Error Prone DefaultCharset](https://errorprone.info/bugpattern/DefaultCharset).
- [MySQL utf8mb4](https://dev.mysql.com/doc/refman/8.4/en/charset-unicode-utf8mb4.html).
