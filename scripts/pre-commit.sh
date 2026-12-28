#!/usr/bin/env bash
set -euo pipefail

PHP_FILES=$(git diff --cached --name-only --diff-filter=ACMR | grep -E '\.php$' || true)
if [ -n "$PHP_FILES" ] && [ -x vendor/bin/pint ]; then
    echo "Running Pint on staged PHP files..."
    # shellcheck disable=SC2086
    vendor/bin/pint --test $PHP_FILES
fi

JS_FILES=$(git diff --cached --name-only --diff-filter=ACMR | grep -E '^resources/js/.*\.js$' || true)
if [ -n "$JS_FILES" ] && [ -x node_modules/.bin/eslint ]; then
    echo "Running ESLint on staged JS files..."
    # shellcheck disable=SC2086
    node_modules/.bin/eslint $JS_FILES
fi
