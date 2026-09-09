set -euo pipefail

extensionName="${1:?module name required}"
destinationDirectory="${2:?new destination directory required}"
[[ "$extensionName" =~ ^[a-z][a-z0-9_]{1,31}$ ]]
[[ ! -e "$destinationDirectory" && ! -L "$destinationDirectory" ]]
moduleConstant="${extensionName^^}"
mkdir -p "$destinationDirectory/src/adapters/zend" "$destinationDirectory/tests"

cat > "$destinationDirectory/config.m4" <<EOF
PHP_ARG_ENABLE([$extensionName], [Enable $extensionName],
  [AS_HELP_STRING([--enable-$extensionName], [Enable $extensionName])], [no])

if test "\$PHP_$moduleConstant" != "no"; then
  PHP_NEW_EXTENSION([$extensionName], [src/adapters/zend/$extensionName.c], [\$ext_shared])
fi
EOF

cat > "$destinationDirectory/src/adapters/zend/$extensionName.c" <<EOF
#ifdef HAVE_CONFIG_H
#include "config.h"
#endif

#include "php.h"

ZEND_BEGIN_ARG_WITH_RETURN_TYPE_INFO_EX(arginfo_${extensionName}_version, 0, 0, IS_STRING, 0)
ZEND_END_ARG_INFO()

PHP_FUNCTION(${extensionName}_version)
{
    ZEND_PARSE_PARAMETERS_NONE();
    RETURN_STRING("0.1.0");
}

static const zend_function_entry ${extensionName}_functions[] = {
    PHP_FE(${extensionName}_version, arginfo_${extensionName}_version)
    PHP_FE_END
};

zend_module_entry ${extensionName}_module_entry = {
    STANDARD_MODULE_HEADER,
    "$extensionName",
    ${extensionName}_functions,
    NULL,
    NULL,
    NULL,
    NULL,
    NULL,
    "0.1.0",
    STANDARD_MODULE_PROPERTIES
};

#ifdef COMPILE_DL_$moduleConstant
ZEND_GET_MODULE($extensionName)
#endif
EOF

cat > "$destinationDirectory/tests/version.phpt" <<EOF
--TEST--
$extensionName reports its public version
--FILE--
<?php

declare(strict_types=1);

echo ${extensionName}_version(), PHP_EOL;
--EXPECT--
0.1.0
EOF
