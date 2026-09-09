import javascript from '@eslint/js';
import stylistic from '@stylistic/eslint-plugin';
import { defineConfig } from 'eslint/config';
import reactHooks from 'eslint-plugin-react-hooks';
import typescript from 'typescript-eslint';

const sourceContracts = {
  rules: {
    'documentation-only': {
      meta: { type: 'problem', schema: [], messages: { forbidden: 'Only necessary docblocks are allowed.' } },
      create(lintContext) {
        return {
          Program() {
            for (const sourceComment of lintContext.sourceCode.getAllComments()) {
              if (sourceComment.type !== 'Block' || !sourceComment.value.startsWith('*')) {
                lintContext.report({ loc: sourceComment.loc, messageId: 'forbidden' });
              }
            }
          },
        };
      },
    },
    'small-classes': {
      meta: { type: 'problem', schema: [], messages: { oversized: 'A class must fit within 200 physical lines.' } },
      create(lintContext) {
        return {
          ClassBody(classBody) {
            const declaration = classBody.parent;
            if (declaration.loc.end.line - declaration.loc.start.line + 1 > 200) {
              lintContext.report({ node: declaration, messageId: 'oversized' });
            }
          },
        };
      },
    },
  },
};

export default defineConfig({
  files: ['**/*.ts', '**/*.tsx'],
  extends: [
    javascript.configs.recommended,
    ...typescript.configs.strictTypeChecked,
    reactHooks.configs.flat.recommended,
  ],
  languageOptions: { parserOptions: { projectService: true, tsconfigRootDir: import.meta.dirname } },
  plugins: { '@stylistic': stylistic, local: sourceContracts },
  rules: {
    '@stylistic/max-len': ['error', { code: 120, tabWidth: 4, ignoreUrls: false }],
    'max-lines': ['error', { max: 300, skipBlankLines: false, skipComments: false }],
    'max-lines-per-function': ['error', { max: 40, skipBlankLines: false, skipComments: false, IIFEs: true }],
    'max-params': ['error', 4],
    'max-depth': ['error', 3],
    complexity: ['error', 8],
    '@typescript-eslint/naming-convention': [
      'error',
      { selector: 'typeParameter', format: ['PascalCase'], custom: { regex: '.{2,}', match: true } },
    ],
    'id-length': ['error', { min: 2, properties: 'never' }],
    'local/documentation-only': 'error',
    'local/small-classes': 'error',
  },
});
